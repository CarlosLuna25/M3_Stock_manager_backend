<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'message' => 'Token no proporcionado'
            ], 401);
        }

        $hashedToken = hash('sha256', $token);
        
        $accessToken = \DB::table('personal_access_tokens')
            ->where('token', $hashedToken)
            ->first();

        if (!$accessToken) {
            return response()->json([
                'message' => 'Token inválido'
            ], 401);
        }

        // Verificar si el token ha expirado
        if ($accessToken->expires_at && now()->isAfter($accessToken->expires_at)) {
            return response()->json([
                'message' => 'Token expirado'
            ], 401);
        }

        // Obtener el usuario
        $user = User::find($accessToken->tokenable_id);

        if (!$user) {
            return response()->json([
                'message' => 'Usuario no encontrado'
            ], 401);
        }

        // Actualizar last_used_at
        \DB::table('personal_access_tokens')
            ->where('id', $accessToken->id)
            ->update(['last_used_at' => now()]);

        // Asignar el usuario a la request
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        return $next($request);
    }
}
