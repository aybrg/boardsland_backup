<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. كنتأكدو بلي صيفط لينا الإيميل والمودباس
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. كنقلبو على الـ Admin فـ Database
        $user = User::where('email', $request->email)->first();

        // 3. يلا مالقيناهش ولا المودباس غالط
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // 4. يلا كان كلشي هو هاداك، كنعطيوه الساروت (Token)
        $token = $user->createToken('admin-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user
        ]);
    }
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = $request->user();

        if (!\Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'L-Mot de passe l-9dim ghalat!'], 400);
        }

        $user->update(['password' => \Hash::make($request->new_password)]);

        return response()->json(['message' => 'Mot de passe tbddel b naja7!']);
    }
}