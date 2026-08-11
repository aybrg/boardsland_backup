<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Artwork;
use Illuminate\Http\Request;

class PublicArtistController extends Controller
{
    // 1. Jbed ga3 l-Fannanin (M-qboulin) + L-Recherche
    public function getArtists(Request $request)
    {
        $query = User::where('role', 'artist')
                     ->where('artist_status', 'approved') // Fannan m-qbol
                     ->with(['artistProfile', 'artworks' => function($q) {
                         // Njbdou GHIR t-tableaux li m-qboulin mn 3nd l-admin w available
                         $q->where('status', 'available')
                           ->where('admin_status', 'approved') 
                           ->latest();
                     }]);

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $artists = $query->get();
        return response()->json($artists);
    }

    // 2. Jbed Profile dyal Fannan wa7ed + T-Tableaux dyalo
    public function getArtistProfile($id)
    {
        // T2eked bli l-fannan m-qbol
        $artist = User::with('artistProfile')
                      ->where('artist_status', 'approved')
                      ->findOrFail($id);
        
        // Jbed GHIR t-tableaux li m-qboulin
        $artworks = Artwork::where('artist_id', $id)
                           ->where('status', 'available')
                           ->where('admin_status', 'approved') 
                           ->latest()
                           ->get();

        return response()->json([
            'artist' => $artist,
            'artworks' => $artworks
        ]);
    }

    // 3. Jbed ga3 t-Tableaux (Explore) + L-Recherche
    public function getAllArtworks(Request $request)
    {
        // Njbdou tableaux m-qboulin li mwalihom 7ta homa m-qboulin
        $query = Artwork::with('artist')
                 ->where('status', 'available')
                 ->where('admin_status', 'approved') 
                 ->whereHas('artist', function($q) {
                     $q->where('artist_status', 'approved');
                 })
                 ->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhereHas('artist', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        return response()->json($query->get());
    }
}