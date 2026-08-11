<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Kan-verifiw wesh sayfet email w password
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Kanjbdou l'user mn la base de données
        $user = User::where('email', $request->email)->first();

        // 3. Kant2kdou wesh l'user kayn w l'mot de passe s7i7 (bla mankhdmo les sessions)
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['L\'email wla l\'mot de passe ghaltin.'],
            ]);
        }

        // 4. Kankriyiw token jdid
        $token = $user->createToken('auth_token')->plainTextToken;

        // 5. Kansayftou l'token w l'user l'React
        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): JsonResponse
    {
        // Kanms7ou l'token fash kaydir logout
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
}