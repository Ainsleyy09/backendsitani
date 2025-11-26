<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            // Kalau role user tidak sesuai
            if (!in_array($user->role, $roles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Set user ke request biar bisa dipakai di controller
            $request->merge(['user' => $user]);
            return $next($request);

        } catch (JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => ' is invalid or expired'
            ], 401);
        }
    }
}
