<?php

namespace App\Http\Controllers\Api; 

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ArtistProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ArtistApplicationController extends Controller
{
    public function apply(Request $request)
    {
        // 1. N-véréfiw l-m3lomat li sifet l-Artist
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20', // 👈 Zidna t-tilifoun
            'bio' => 'nullable|string',
            'rib' => 'nullable|string|max:50',
            'portfolio_link' => 'nullable|url', // 👈 Zidna l-lien
            'instagram_handle' => 'nullable|string|max:255', // 👈 Zidna instagram
            'portfolio_images' => 'required|array|min:1|max:3',
            'portfolio_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' // 👈 Zidna webp
        ]);

        // N-bdaw Transaction
        DB::beginTransaction();

        try {
            // 2. N-creyiw l-Compte (User) b status 'pending'
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone, // 👈 Dkhlnah hna
                'password' => Hash::make($request->password),
                'role' => 'artist',
                'artist_status' => 'pending', 
            ]);

            // 3. N-sauvegardiw t-Tsawer f l-Dossier 'storage/app/public/portfolios'
            $imagePaths = [];
            if ($request->hasFile('portfolio_images')) {
                foreach ($request->file('portfolio_images') as $image) {
                    $path = $image->store('portfolios', 'public');
                    $imagePaths[] = $path;
                }
            }

            // 4. N-creyiw l-Profile dyal l-Artist w n-lssoqh m3a l-User
            ArtistProfile::create([
                'user_id' => $user->id,
                'bio' => $request->bio,
                'rib' => $request->rib,
                'portfolio_link' => $request->portfolio_link, // 👈 Dkhlnah hna
                'instagram_handle' => $request->instagram_handle, // 👈 Dkhlnah hna
                'portfolio_images' => $imagePaths, 
            ]);

            // Ila kolchi daz b naja7, kan-validiw l-Khedma
            DB::commit();

            return response()->json([
                'message' => 'Application received successfully! Please wait for admin approval.'
            ], 201);

        } catch (\Exception $e) {
            // Ila wq3at chi erreur, kan-ms7ou dakchi li t-creya
            DB::rollBack();
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }
}