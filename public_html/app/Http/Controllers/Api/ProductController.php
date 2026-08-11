<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // 👈 Jme3na Category w 7sebna l-Commandes li "delivered"
        $query = Product::with('category')
            ->withCount(['orders as total_sold' => function ($query) {
                $query->where('status', 'delivered')
                      ->select(DB::raw('COALESCE(sum(quantity), 0)')); // Zidna COALESCE bash ila kan 0 mabi3a ma-y3tish Null w y-khsser t-tartib
            }]);

        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('name', $request->category); 
            });
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // 🧠 T-TARTIB D-DKI (Smart Sorting)
        if ($request->filled('sort')) {
            if ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            } elseif ($request->sort === 'newest') {
                $query->latest(); // Jdad homa l-lowlin
            } elseif ($request->sort === 'best_sellers') {
                // 🚨 Zidna Best Sellers hna ila khtarha l-klyan mn l-Menu
                $query->orderBy('total_sold', 'desc')->latest();
            } else {
                // Fallback (Our Picks / Default)
                $query->orderBy('sort_order', 'asc')->latest();
            }
        } else {
            // 🔥 PAR DÉFAUT: T-tertib L-Yadawi li k-t-dir nta f l-Admin (sort_order)
            $query->orderBy('sort_order', 'asc')->latest();
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        return response()->json($product);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'base_width' => 'required|numeric|min:1',
            'base_height' => 'required|numeric|min:1',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = url('storage/' . $path);
        }
        
        // Mockup
        if ($request->hasFile('mockup_image')) {
            $mockupPath = $request->file('mockup_image')->store('products/mockups', 'public');
            $data['mockup_image'] = url('storage/' . $mockupPath);
        }

        $product = Product::create($data);
        $product->load('category'); 
        return response()->json($product, 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'base_width' => 'nullable|numeric|min:1',
            'base_height' => 'nullable|numeric|min:1',
        ]);
        
        // N7iydo image w mockup_image mn data l3adiya bash matsjelsh null
        $data = $request->except(['image', 'mockup_image', '_method']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = url('storage/' . $path);
        }
        
        // Mockup
        if ($request->hasFile('mockup_image')) {
            $mockupPath = $request->file('mockup_image')->store('products/mockups', 'public');
            $data['mockup_image'] = url('storage/' . $mockupPath);
        }

        $product->update($data);
        $product->load('category');
        return response()->json($product);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(['message' => 'Product deleted successfully']);
    }

    // 🚀 Fonction li k-t-sauvegarder t-tertib jdid (Reorder)
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.sort_order' => 'required|integer',
        ]);

        foreach ($request->items as $item) {
            \App\Models\Product::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['message' => 'Order updated successfully']);
    }
}