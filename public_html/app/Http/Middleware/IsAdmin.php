<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Kan-véréfiw wach m-connecté W wach l-role dyalo admin
        if ($request->user() && $request->user()->role === 'admin') {
            return $next($request); // Khelih y-douz
        }

        // Ila ma-kansh admin, n-siftou lih 403 (Forbidden)
        return response()->json([
            'success' => false,
            'message' => 'Access Denied: You are not an Admin! 🛑'
        ], 403);
    }
}