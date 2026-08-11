<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Models\Order;
use App\Models\Product;
use App\Http\Controllers\Api\ArtistApplicationController;
use App\Http\Controllers\Api\AdminArtistController;
use App\Http\Controllers\Api\ArtistArtworkController;
use App\Http\Controllers\Api\PublicArtistController;
use App\Http\Controllers\Api\ArtistProfileController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminController; // 👈 ZIDNA HADI HNA BASH N-QDROU N-KHEDMOU BIHA
use App\Http\Controllers\Api\FlashSaleController;

// 1. User Authentifié (Sanctum)
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// 2. Les routes dyal l'Client (Public)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']); 
Route::post('/orders', [OrderController::class, 'store']); 

// Public Artist Routes
Route::post('/artist/apply', [ArtistApplicationController::class, 'apply']);
Route::get('/public/artists', [PublicArtistController::class, 'getArtists']);
Route::get('/public/artists/{id}', [PublicArtistController::class, 'getArtistProfile']);
Route::get('/public/artworks', [PublicArtistController::class, 'getAllArtworks']);
// ==========================================
// 🟢 PUBLIC ROUTES (L-Shop)
// ==========================================
Route::get('/flash-sales', [FlashSaleController::class, 'indexPublic']);
// Custom Auth & Reset Password (API pure, bla Breeze)
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [PasswordResetController::class, 'updatePassword']);

// ====================================================================
// 🔒 3. SECURE ROUTES (Ykhdmo ghir ila kan l-user connecté / token kayn)
// ====================================================================
Route::middleware('auth:sanctum')->group(function () {
    
    // 🔑 Route dyal Reset Password (L'ay wa7ed m-connecté Admin ola Artist)
    Route::post('/user/change-password', [AuthController::class, 'changePassword']);
    
    // 🎨 L-Routes dyal l-Artist
    Route::get('/artist/stats', [ArtistArtworkController::class, 'getStats']);
    
    // ⚙️ Settings dyal l-Artist (Daba m-rbotin b l-Controller S7i7)
    Route::get('/artist/settings', [ArtistProfileController::class, 'getSettings']);
    Route::post('/artist/settings', [ArtistProfileController::class, 'updateSettings']);
    
    Route::get('/artist/artworks', [ArtistArtworkController::class, 'index']);
    Route::post('/artist/artworks', [ArtistArtworkController::class, 'store']);
    Route::put('/artist/artworks/{id}', [ArtistArtworkController::class, 'update']);
    Route::delete('/artist/artworks/{id}', [ArtistArtworkController::class, 'destroy']);

});

// ====================================================================
// 🛡️ 4. Les routes dyal l'Admin (Dashboard) - SECURED B ISADMIN
// ====================================================================
Route::middleware(['auth:sanctum', \App\Http\Middleware\IsAdmin::class])->group(function () {
    
    Route::get('/admin/products', [ProductController::class, 'index']);
    Route::post('/admin/products', [ProductController::class, 'store']);
    Route::put('/admin/products/{id}', [ProductController::class, 'update']);
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy']);

    Route::post('/admin/categories', [CategoryController::class, 'store']);
    Route::post('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    Route::get('/admin/orders', [OrderController::class, 'index']);
    Route::put('/admin/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/admin/orders/{id}', [OrderController::class, 'destroy']);
    Route::get('/admin/orders/{id}/download', [OrderController::class, 'downloadImage']);

    Route::get('/admin/artists/pending', [AdminArtistController::class, 'getPendingApplications']);
    Route::post('/admin/artists/{id}/approve', [AdminArtistController::class, 'approveArtist']);
    Route::post('/admin/artists/{id}/reject', [AdminArtistController::class, 'rejectArtist']);
    Route::get('/admin/artists/active', [AdminArtistController::class, 'getActiveArtists']);
    // Route dyal l-Khlas (Payout)
    Route::post('/admin/artists/{id}/pay', [AdminArtistController::class, 'payArtist']);
    Route::post('/admin/products/reorder', [\App\Http\Controllers\Api\ProductController::class, 'reorder']);
    // =======================================================
    // 👨‍🎨 GESTION DES ARTISTES (ADMIN)
    // =======================================================
    Route::get('/admin/artists', [AdminArtistController::class, 'getAllArtists']);
    Route::get('/admin/artists/pending', [AdminArtistController::class, 'getPendingApplications']);
    Route::get('/admin/artists/active', [AdminArtistController::class, 'getActiveArtists']);
    
    // Had route we7da kat-dir Approve, Reject, w Suspend (B 'PUT' methode)
    Route::put('/admin/artists/{id}/status', [AdminArtistController::class, 'updateArtistStatus']);
    
    // Route bash y-tred l-Artist "Featured"
    Route::put('/admin/artists/{id}/feature', [AdminArtistController::class, 'toggleArtistFeature']);
    Route::put('/admin/artists/{id}/commission', [AdminArtistController::class, 'updateCommission']);
    // =======================================================
    // 🖼️ GESTION DES ARTWORKS (ADMIN)
    // =======================================================
    Route::get('/admin/artworks', [AdminArtistController::class, 'getArtworks']);
    Route::put('/admin/artworks/{id}/status', [AdminArtistController::class, 'updateArtworkStatus']);

    // 👈 L-QALEB HNA: 7iydna dik l-fonction l-qdima w rbotnaha b l-controller li saybnah jdid
    Route::get('/admin/stats', [AdminController::class, 'getDashboardStats']);
    Route::prefix('admin')->group(function () {
    // ... (les routes l-qdam dyalek dyal admin k-y-kounou hna)
    
    // 🔥 Routes dyal Flash Sales l-Admin
    Route::get('/flash-sales/cancelled', [FlashSaleController::class, 'getCancelledOrders']);
    Route::get('/flash-sales', [FlashSaleController::class, 'indexAdmin']);
    Route::post('/flash-sales', [FlashSaleController::class, 'store']);
    Route::delete('/flash-sales/{id}', [FlashSaleController::class, 'destroy']);
});
    // 📊 PRODUCT STATS 
    Route::get('/admin/product-stats', function () {
        $products = App\Models\Product::with('orders')->get();
        
        $stats = $products->map(function ($product) {
            $allOrders = $product->orders;
            $deliveredOrders = $allOrders->where('status', 'delivered');

            $totalSold = $deliveredOrders->sum('quantity');
            
            $totalRevenue = $deliveredOrders->sum(function ($order) use ($product) {
                $price = $order->custom_price ?? $product->price;
                return $order->quantity * $price;
            });

            $pendingCount = $allOrders->where('status', 'pending')->count();
            $processingCount = $allOrders->where('status', 'processing')->count();
            $cancelledCount = $allOrders->where('status', 'cancelled')->count();
            $totalOrdersCount = $allOrders->count();

            return [
                'id' => $product->id,
                'title' => $product->title,
                'image' => $product->image,
                'category' => $product->category ? $product->category->name : 'N/A',
                'total_sold' => $totalSold,
                'total_revenue' => $totalRevenue,
                'pending_count' => $pendingCount,
                'processing_count' => $processingCount,
                'cancelled_count' => $cancelledCount,
                'total_orders_count' => $totalOrdersCount,
            ];
        })->sortByDesc('total_revenue')->values();

        return response()->json($stats);
    });
});

// 🚨 5. L'Auth dyal Breeze (Login, Logout...)
require __DIR__.'/auth.php';