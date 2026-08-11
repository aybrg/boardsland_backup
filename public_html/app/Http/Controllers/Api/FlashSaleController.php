<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\Order;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    // 🔴 1. API l-Admin: Jbed l-Orders li annulaw w baqyin ma-t-zadoush f Flash Sales
    public function getCancelledOrders()
    {
        $orders = Order::with(['product', 'artwork'])
            ->where('status', 'cancelled')
            ->doesntHave('flashSale') // 🚀 Qaleb: jbed ghir li ma-3ndhomsh flash sale
            ->latest()
            ->get();
            
        return response()->json($orders);
    }

    // 🔴 2. API l-Admin: Creeyi Flash Sale jdida w publiyiha
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'discounted_price' => 'required|numeric|min:0',
        ]);

        $flashSale = FlashSale::create([
            'order_id' => $request->order_id,
            'discounted_price' => $request->discounted_price,
            'is_published' => true, // Kan-publiyoha nishan mli k-t-t-creeya
        ]);

        // Kan-jbdouha m3a l-ma3loumat d-l-order bash n-reddouha l-Frontend
        $flashSale->load('order.product', 'order.artwork');

        return response()->json(['success' => true, 'flash_sale' => $flashSale], 201);
    }

    // 🔴 3. API l-Admin: Jbed l-Flash Sales kamlin (bash t-gérihom f l-Admin panel)
    public function indexAdmin()
    {
        $flashSales = FlashSale::with(['order.product', 'order.artwork'])->latest()->get();
        return response()->json($flashSales);
    }

    // 🟢 4. API l-Public: Jbed l-Flash Sales l-Shop (ghir li is_published = true)
    public function indexPublic()
    {
        $flashSales = FlashSale::with(['order.product', 'order.artwork'])
            ->where('is_published', true)
            ->latest()
            ->get();
            
        return response()->json($flashSales);
    }

    // 🔴 5. API l-Admin: Mse7 Flash Sale (ila t-ba3at awla bghiti t-7iydha)
    public function destroy($id)
    {
        FlashSale::findOrFail($id)->delete();
        return response()->json(['message' => 'Flash sale deleted successfully']);
    }
}