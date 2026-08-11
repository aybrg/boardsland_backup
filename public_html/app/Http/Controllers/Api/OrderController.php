<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Artwork; 
use App\Models\FlashSale; // 🛡️ Zidna l-Model dyal FlashSale
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; 

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['product', 'artwork'])->latest()->get();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        if (is_string($request->product_id) && str_starts_with($request->product_id, 'flash_')) {
            $request->merge([
                'item_type' => 'flash_sale',
                'product_id' => str_replace('flash_', '', $request->product_id)
            ]);
        }

        $data = $request->validate([
            'product_id' => 'nullable', 
            'artwork_id' => 'nullable|exists:artworks,id', 
            'item_type' => 'nullable|string', 
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'city' => 'required|string|max:100',
            'address' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'width' => 'nullable|numeric|min:1',  
            'height' => 'nullable|numeric|min:1',
            'custom_base64' => 'nullable|string', 
            'custom_price' => 'nullable|numeric',
            'price' => 'nullable|numeric',         
            'shipping_cost' => 'nullable|numeric', 
            'frame_type' => 'nullable|string|in:sans_cadre,mdf,americain',
            'custom_image' => 'nullable|string'
        ]);

        $shippingCost = $data['shipping_cost'] ?? 0;
        unset($data['shipping_cost']);
        unset($data['price']);

        $rawProductId = (string) $request->input('product_id');
        
        if (strpos($rawProductId, 'flash_') === 0) { 
            $data['item_type'] = 'flash_sale'; 
            $data['product_id'] = str_replace('flash_', '', $rawProductId); 
        } else {
            $data['item_type'] = $data['item_type'] ?? 'print'; 
        }

        if ($request->has('custom_image') && filter_var($request->custom_image, FILTER_VALIDATE_URL)) {
            $data['custom_image'] = $request->custom_image;
        }

        if (!empty($data['custom_base64'])) {
            $image_parts = explode(";base64,", $data['custom_base64']);
            
            if (count($image_parts) == 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $fileName = uniqid() . '.png'; 
                $fileFolder = 'custom_designs/';
                
                Storage::disk('public')->put($fileFolder . $fileName, $image_base64);
                $data['custom_image'] = url('storage/' . $fileFolder . $fileName);
            }
            unset($data['custom_base64']); 
        }
        
        // ⚡ 4. Pricing Logic (SECURED)
        // ⚡ Pricing Logic (SECURED)
        if ($data['item_type'] === 'flash_sale') {
            $flashSale = FlashSale::find($data['product_id']);
            
            if (!$flashSale) {
                return response()->json([
                    'success' => false, 
                    'error' => 'Security Error: Flash sale item not found.'
                ], 404);
            }

            // 🛡️ FIX: K-n-khdmou b-l-colonne 'discount_price'
            $data['custom_price'] = $flashSale->discount_price + $shippingCost;
            $data['frame_type'] = $data['frame_type'] ?? 'sans_cadre'; 
        }
        elseif ($data['item_type'] === 'artwork' && !empty($data['artwork_id'])) {
            $artwork = Artwork::find($data['artwork_id']);
            if ($artwork) {
                $data['custom_price'] = $artwork->price + $shippingCost; 
                $data['frame_type'] = 'sans_cadre'; 
            }
        } 
        elseif (!empty($data['width']) && !empty($data['height'])) {
            $w = (float) $data['width'];
            $h = (float) $data['height'];
            $frameType = $data['frame_type'] ?? 'sans_cadre';

            $baseValue = $w + $h;
            $perimeter = ($w + $h) * 2;
            $pricePerMeter = 20; 

            if ($frameType === 'americain') {
                $perimeter += 40; 
                $pricePerMeter = 80; 
            } else if ($frameType === 'mdf') {
                $pricePerMeter = 30; 
            }

            $frameCost = ($perimeter / 100) * $pricePerMeter;
            $adsCost = 0; 
            $subtotal = $baseValue + $frameCost + $adsCost;

            $marginMultiplier = $frameType === 'americain' ? 1.4 : 1.6; 
            $finalPrice = $subtotal * $marginMultiplier;

            $calculatedTotal = (round($finalPrice / 5) * 5) - 1;
            
            $frontendPrice = $request->input('price') ?? $request->input('custom_price');
            
            if ($frontendPrice && abs($frontendPrice - $calculatedTotal) < 5) {
                $data['custom_price'] = $frontendPrice + $shippingCost;
            } else {
                $data['custom_price'] = $calculatedTotal + $shippingCost;
            }
        }

        $data['status'] = 'pending';
        $data['frame_type'] = $data['frame_type'] ?? 'sans_cadre'; 

        // 🚨 SECURITY PATCH CHECK
        if (!isset($data['custom_price']) || $data['custom_price'] <= 0) {
            return response()->json([
                'success' => false, 
                'error' => 'Security Error: Invalid price calculation. Missing dimensions or price tampering detected.'
            ], 400);
        }
        
        $order = Order::create($data);
        
        return response()->json(['success' => true, 'order' => $order], 201);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        if ($request->has('status')) {
            $request->merge([
                'status' => strtolower($request->status)
            ]);
        }

        $request->validate(['status' => 'required|in:pending,confirmed,delivered,cancelled']);
        
        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);
        $order->load(['product', 'artwork', 'artwork.artist.artistProfile']); 

        if ($newStatus === 'delivered' && $oldStatus !== 'delivered' && $order->item_type === 'artwork' && $order->artwork) {
            $artistProfile = $order->artwork->artist->artistProfile;
            if ($artistProfile) {
                $totalPrice = $order->custom_price * $order->quantity;
                $commissionPercentage = $artistProfile->commission_rate ?? 20;
                
                $artistPercentage = (100 - $commissionPercentage) / 100;
                $artistEarnings = $totalPrice * $artistPercentage; 

                $artistProfile->balance += $artistEarnings;
                $artistProfile->save();

                $order->artwork->update(['status' => 'sold']);
            }
        }

        if ($oldStatus === 'delivered' && $newStatus !== 'delivered' && $order->item_type === 'artwork' && $order->artwork) {
            $artistProfile = $order->artwork->artist->artistProfile;
            if ($artistProfile) {
                $totalPrice = $order->custom_price * $order->quantity;
                $commissionPercentage = $artistProfile->commission_rate ?? 20;
                $artistPercentage = (100 - $commissionPercentage) / 100;
                $artistEarnings = $totalPrice * $artistPercentage; 
                
                $artistProfile->balance = max(0, $artistProfile->balance - $artistEarnings);
                $artistProfile->save();

                $order->artwork->update(['status' => 'available']);
            }
        }

        return response()->json($order);
    }

    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return response()->json(['message' => 'Order deleted successfully']);
    }

    public function downloadImage($id)
    {
        $order = Order::findOrFail($id);
        
        if ($order->custom_image) {
            $parts = explode('/storage/', $order->custom_image);
            $path = end($parts);
            return Storage::disk('public')->download($path);
        }
        
        return response()->json(['error' => 'No image found'], 404);
    }
}