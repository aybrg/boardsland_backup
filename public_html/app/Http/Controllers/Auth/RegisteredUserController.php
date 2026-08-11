<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): Response
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 🚨 SECURITY PATCH: Hna k-n-forciw l-role y-koun 'user' awla 'client' b-zzez!
        // Wakha y-sift l-Hacker 'role' f l-Request, ghadi n-tjahlouh.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->string('password')),
            'role' => 'user', // 👈 HADI HYA L-QOFLA D-SÉCURITÉ! (Tqder t-dirha 'client' ila knti msemiha hakka f DB)
        ]);

        event(new Registered($user));

        Auth::login($user);

        return response()->noContent();
    }
}