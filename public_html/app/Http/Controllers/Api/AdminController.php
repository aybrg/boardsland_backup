<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Artwork;
use App\Models\Order; // 👈 Zidnaha bash n-jbdou l-Orders
use App\Models\Product; // 👈 Zidnaha bash n-jbdou l-Products

class AdminController extends Controller
{
    // ==========================================
    // 📊 GESTION DES STATISTIQUES (DASHBOARD)
    // ==========================================
    public function getDashboardStats()
    {
        // 👈 L-QALEB HNA: N-7sbou l-flouss GHIR dyal l-Orders li "Delivered"
        $totalRevenue = Order::where('status', 'delivered')->get()->sum(function ($order) {
            return (float) ($order->custom_price ?? 0) * (int) $order->quantity;
        });

        // N-7sbou ga3 l-orders li kaynin (bash n-biyenohom f "Total Orders")
        $totalOrders = Order::count();

        // N-7sbou sh7al mn produit w tableau kayn f s-site
        $totalProducts = Product::count() + Artwork::where('status', 'available')->count();

        // N-jbdou akhir 5 commandes m3a m3lomathom bash y-bano f l-Jadwel
        $recentOrders = Order::with(['product', 'artwork'])
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'total_revenue' => $totalRevenue,
            'total_orders' => $totalOrders,
            'total_products' => $totalProducts,
            'recent_orders' => $recentOrders
        ]);
    }

    // ==========================================
    // 🎨 GESTION DES ARTISTES
    // ==========================================

    // 1. N-jbdou ga3 l-Artists m3a l-profil dyalhom
    public function getArtists()
    {
        $artists = User::where('role', 'artist')
            ->with('artistProfile')
            ->latest()
            ->get();
            
        return response()->json($artists);
    }

    // 2. Valider ola Suspendre compte Artist (Approve/Reject/Suspend)
    public function updateArtistStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended'
        ]);

        $artist = User::where('role', 'artist')->findOrFail($id);
        $artist->update(['artist_status' => $request->status]);

        return response()->json([
            'message' => 'Artist status updated successfully!',
            'artist' => $artist
        ]);
    }

    // 3. N-redou l-Artist "Featured" (Njem wa3r f l-Accueil) ola n-7iydoha lih
    public function toggleArtistFeature($id)
    {
        $artist = User::where('role', 'artist')->findOrFail($id);
        
        if ($artist->artistProfile) {
            $artist->artistProfile->update([
                'is_featured' => !$artist->artistProfile->is_featured
            ]);
        }

        return response()->json([
            'message' => 'Artist feature status toggled!'
        ]);
    }

    // ==========================================
    // 🖼️ GESTION DES ARTWORKS (TABLEAUX)
    // ==========================================

    // 4. N-jbdou ga3 t-tableaux m3a mwalihom
    public function getArtworks()
    {
        $artworks = Artwork::with('artist')->latest()->get();
        return response()->json($artworks);
    }

    // 5. Valider, R-feth, ola Suspendre Artwork m3a s-sabab (Feedback)
    public function updateArtworkStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended',
            'reason' => 'nullable|string' // S-sabab dyal r-rafd
        ]);

        $artwork = Artwork::findOrFail($id);
        
        $artwork->update([
            'admin_status' => $request->status,
            // Ila trfed, n-sauvegardiw s-sabab, ila t-qbel n-ms7ou s-sabab l-qdim
            'rejection_reason' => $request->status === 'rejected' ? $request->reason : null
        ]);

        return response()->json([
            'message' => 'Artwork status updated!',
            'artwork' => $artwork
        ]);
    }
}