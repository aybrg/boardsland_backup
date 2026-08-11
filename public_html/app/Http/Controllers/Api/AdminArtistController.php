<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ArtistApprovedMail;
use App\Mail\ArtworkStatusMail;

class AdminArtistController extends Controller
{
    // ==========================================
    // 👨‍🎨 GESTION DES ARTISTES
    // ==========================================

    // Jbed ga3 l-Artists (Bash l-Admin y-shouf kolshi f datatable we7da)
    public function getAllArtists()
    {
        $artists = User::with('artistProfile')
            ->where('role', 'artist')
            ->latest()
            ->get();
            
        return response()->json($artists);
    }

    // Jbed ghir les pending
    public function getPendingApplications()
    {
        $applications = User::with('artistProfile')
            ->where('role', 'artist')
            ->where('artist_status', 'pending')
            ->get();
            
        return response()->json($applications);
    }

    // Jbed ghir l-actifs
    // Jbed l-actifs w l-suspended (bash l-admin y-shoufhom b-jouj f l-liste)
    public function getActiveArtists()
    {
        $artists = User::where('role', 'artist')
            ->whereIn('artist_status', ['approved', 'suspended']) // 👈 L-QALEB HNA
            ->with('artistProfile')
            ->get();

        return response()->json($artists);
    }

    // 🌟 Fonction jdida w mzouwna: t-beddel status l-ay 7aja (Approve, Reject, Suspend)
    public function updateArtistStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended'
        ]);

        $user = User::findOrFail($id);
        
        // Ila kan t-qbel l-awal merra (kan pending w wlla approved), n-sayftou lih Email
        if ($request->status === 'approved' && $user->artist_status !== 'approved') {
            Mail::to($user->email)->send(new ArtistApprovedMail($user));
        }

        $user->artist_status = $request->status;
        $user->save();

        return response()->json([
            'message' => "Artist status updated to {$request->status} successfully!",
            'artist' => $user
        ]);
    }

    // ⭐ Red l-Artist "Featured" (Njem) bash y-ban f l-Accueil
    public function toggleArtistFeature($id)
    {
        $user = User::where('role', 'artist')->findOrFail($id);
        
        if ($user->artistProfile) {
            $user->artistProfile->update([
                'is_featured' => !$user->artistProfile->is_featured
            ]);
        }

        return response()->json(['message' => 'Artist feature status updated!']);
    }

    // ==========================================
    // 🖼️ GESTION DES ARTWORKS (TABLEAUX)
    // ==========================================

    // Jbed ga3 t-tableaux (Pending, Approved, Suspended...)
    public function getArtworks()
    {
        $artworks = Artwork::with('artist')->latest()->get();
        return response()->json($artworks);
    }

    // Valider ola Suspendre Artwork m3a s-sabab (Feedback)
    public function updateArtworkStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,approved,rejected,suspended',
        'reason' => 'nullable|string'
    ]);

    $artwork = Artwork::with('artist')->findOrFail($id); // 👈 T2eked derti with('artist')
    
    $artwork->update([
        'admin_status' => $request->status,
        'rejection_reason' => in_array($request->status, ['rejected', 'suspended']) ? $request->reason : null
    ]);

    // 👈 Tiri l-Email l-Artist
    if (in_array($request->status, ['approved', 'rejected'])) {
        Mail::to($artwork->artist->email)->send(new ArtworkStatusMail($artwork, $request->status, $request->reason));
    }

    return response()->json([
        'message' => "Artwork status updated to {$request->status}!",
        'artwork' => $artwork
    ]);
    
}
// ==========================================
    // 💸 GESTION DES PAIEMENTS (PAYOUTS)
    // ==========================================
    public function payArtist($id)
    {
        $artist = User::with('artistProfile')->where('role', 'artist')->findOrFail($id);
        
        if ($artist->artistProfile && $artist->artistProfile->balance > 0) {
            $amount = $artist->artistProfile->balance;
            
            // N-reddou l-Balance l 0
            $artist->artistProfile->update(['balance' => 0]);
            
            return response()->json([
                'message' => "Successfully paid {$amount} MAD to {$artist->name}!",
                'artist' => $artist
            ]);
        }
        
        return response()->json(['message' => 'This artist has no pending balance to pay.'], 400);
    }
    // 💸 Beddel l-Commission dyal l-Artist
    public function updateCommission(Request $request, $id)
    {
        $request->validate(['commission_rate' => 'required|numeric|min:0|max:100']);
        
        $artist = User::where('role', 'artist')->findOrFail($id);
        
        if ($artist->artistProfile) {
            $artist->artistProfile->update(['commission_rate' => $request->commission_rate]);
        }

        return response()->json(['message' => 'Commission updated!']);
    }
}