<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Throwable;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        // 1. Ambil Authorization Header
        $authorization = $request->header('Authorization');

        // 2. Periksa apakah Bearer Token tersedia
        if (
            !is_string($authorization) ||
            !preg_match(
                '/^Bearer\s+(.+)$/i',
                trim($authorization),
                $matches
            )
        ) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $token = trim($matches[1]);

        $secret = (string) config('jwt.secret');

        if ($secret === '' || strlen($secret) < 32) {
            return response()->json([
                'message' => 'JWT secret belum dikonfigurasi.'
            ], 500);
        }

        // 3. Verifikasi token JWT
        try {

            $payload = JWT::decode(
                $token,
                new Key(
                    $secret,
                    config('jwt.algorithm', 'HS256')
                )
            );

        } catch (Throwable $exception) {

            return response()->json([
                'message' => 'Token is invalid.'
            ], 401);

        }

        // 4. Ambil user ID dari payload
        $userId = $payload->sub ?? null;

        if ($userId === null) {
            return response()->json([
                'message' => 'Token is invalid.'
            ], 401);
        }

        // 5. Cari pemilik token di database
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'Token is invalid.'
            ], 401);
        }

        // 6. Pasang user ke request
        $request->setUserResolver(fn () => $user);

        // 7. Lanjutkan request ke controller
        return $next($request);
    }
}
