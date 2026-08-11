<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Artwork;

class ArtistArtworkController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'images' => 'required|array', 
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:50000', 
        ]);

        try {
            $imagePaths = [];

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('artworks', 'public');
                    $imagePaths[] = $path;
                }
            }

            $artwork = Artwork::create([
                'artist_id' => $request->user()->id,
                'title' => $request->title,
                'price' => $request->price,
                'description' => $request->description,
                'width' => $request->width,
                'height' => $request->height,
                'images' => $imagePaths, 
                'status' => 'available', 
                'admin_status' => 'pending', 
                'commission_rate' => 20,
            ]);

            return response()->json([
                'message' => 'Artwork uploaded successfully and is pending admin review!',
                'artwork' => $artwork
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to upload artwork: ' . $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        $artworks = Artwork::where('artist_id', $request->user()->id)->latest()->get();
        return response()->json($artworks);
    }

    public function update(Request $request, $id)
    {
        $artwork = Artwork::where('id', $id)->where('artist_id', $request->user()->id)->firstOrFail();
        
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:available,sold'
        ]);

        if (in_array($artwork->admin_status, ['rejected', 'suspended'])) {
            $data['admin_status'] = 'pending';
            $data['rejection_reason'] = null;
        }

        $artwork->update($data);
        return response()->json(['success' => true, 'artwork' => $artwork]);
    }

    public function destroy(Request $request, $id)
    {
        $artwork = Artwork::where('id', $id)->where('artist_id', $request->user()->id)->firstOrFail();
        
        if (is_array($artwork->images)) {
            foreach ($artwork->images as $imagePath) {
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($imagePath);
                }
            }
        }
        
        $artwork->delete();
        return response()->json(['success' => true]);
    }

    // 💸 L-QALEB HNA: N-qaddou l-Stats w l-Flouss bla Erreur
    public function getStats(Request $request)
    {
        try {
            $user = clone $request->user();
            $user->load('artistProfile');
            $artistId = $user->id;
            
            $totalArtworks = Artwork::where('artist_id', $artistId)
                                    ->where('admin_status', 'approved')
                                    ->count();

            // N-jbdou ga3 l-orders bash y-bano f l-Liste
            $allArtistOrders = \App\Models\Order::with('artwork')
                ->where('item_type', 'artwork')
                ->get()
                ->filter(function ($order) use ($artistId) {
                    return $order->artwork && $order->artwork->artist_id == $artistId;
                });

            // N-7sbou l-Flouss GHIR mn l-Orders li wslou "Delivered"
            $deliveredOrders = $allArtistOrders->filter(function ($order) {
                return $order->status === 'delivered';
            });

            $soldPieces = $deliveredOrders->sum('quantity');
            $totalRevenue = $deliveredOrders->sum(function($order) {
                return (float) ($order->custom_price ?? 0) * (int) $order->quantity;
            });
            
            // ?-> kat-sme7 l-code y-kamal bla erreur wakha ykoun l-profil null
            $commissionRate = $user->artistProfile?->commission_rate ?? 20;
            $artistEarnings = $totalRevenue * ((100 - $commissionRate) / 100); 

            return response()->json([
                'total_artworks' => $totalArtworks,
                'sold_pieces' => (int) $soldPieces,
                'total_earnings' => (float) $artistEarnings,
                'balance' => (float) ($user->artistProfile?->balance ?? 0),
                'commission_rate' => (float) $commissionRate,
                'recent_orders' => $allArtistOrders->sortByDesc('created_at')->take(5)->values()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Backend Error: ' . $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}