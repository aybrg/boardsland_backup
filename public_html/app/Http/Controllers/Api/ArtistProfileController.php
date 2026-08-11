<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ArtistProfile;
use Illuminate\Support\Facades\Storage;

class ArtistProfileController extends Controller
{
    // Jbed m3lomat l-profile
    public function getSettings(Request $request)
    {
        $user = $request->user()->load('artistProfile');
        return response()->json($user);
    }

    // Sauvegardi m3lomat jdad (w t-tswira)
    public function updateSettings(Request $request)
    {
        $user = $request->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'instagram_handle' => 'nullable|string',
            'portfolio_link' => 'nullable|url',
            'rib' => 'nullable|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Max 2MB
        ]);

        $user->name = $request->name;

        // Ila sift l-Artist tswira jdida (Avatar)
        if ($request->hasFile('avatar')) {
            // Mse7 l-qdim ila kan 3ndo bash ma n-3mroush s-serveur
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }
        
        $user->save();

        // N-qadou ola n-creyiw ArtistProfile (RIB, Bio, Social)
        ArtistProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'bio' => $request->bio,
                'instagram_handle' => $request->instagram_handle,
                'portfolio_link' => $request->portfolio_link,
                'rib' => $request->rib,
            ]
        );

        return response()->json([
            'message' => 'Profile updated successfully!', 
            'user' => $user->load('artistProfile')
        ]);
    }
}