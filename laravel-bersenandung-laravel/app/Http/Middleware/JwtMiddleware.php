<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authHeader = $request->header('Authorization');

        if (!$authHeader) {
            return response()->json([
                'message' => 'No token provided'
            ], 403);
        }

        // Extract token from "Bearer TOKEN"
        $token = null;
        if (preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        }

        if (!$token) {
            return response()->json([
                'message' => 'No token provided'
            ], 403);
        }

        try {
            $secret = config('app.jwt_secret');
            \Log::info('JWT Debug - Secret: ' . substr($secret, 0, 10) . '...');
            \Log::info('JWT Debug - Token: ' . substr($token, 0, 50) . '...');
            
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));

            // Attach user info to request (convert stdClass to object with id property)
            $userObj = new \stdClass();
            $userObj->id = $decoded->id;
            $userObj->email = $decoded->email;
            $userObj->name = $decoded->username ?? $decoded->name ?? '';
            $userObj->role = $decoded->role;
            $request->user = $userObj;

        } catch (\Exception $e) {
            \Log::error('JWT Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Unauthorized: Invalid token',
                'error' => $e->getMessage()
            ], 401);
        }

        return $next($request);
    }
}
