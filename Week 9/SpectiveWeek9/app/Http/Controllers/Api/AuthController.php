<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input dari client
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Cari user berdasarkan email
        $user = User::where(
            'email',
            $credentials['email']
        )->first();

        // 3. Verifikasi keberadaan user dan password
        if (
            !$user ||
            !Hash::check(
                $credentials['password'],
                $user->password
            )
        ) {
            return response()->json([
                'message' => 'Email atau password salah.'
            ], 401);
        }

        // 4. Pastikan JWT secret sudah tersedia
        $secret = (string) config('jwt.secret');

        if ($secret === '' || strlen($secret) < 32) {
            return response()->json([
                'message' => 'JWT secret belum dikonfigurasi.'
            ], 500);
        }

        // 5. Membuat payload JWT
        $issuedAt = time();

        $payload = [
            'iss' => config('app.url'),
            'sub' => (string) $user->id,
            'iat' => $issuedAt,
            'exp' => $issuedAt + (
                (int) config('jwt.ttl', 60) * 60
            ),
        ];

        // 6. Membuat token JWT
        $token = JWT::encode(
            $payload,
            $secret,
            config('jwt.algorithm', 'HS256')
        );

        // 7. Mengirimkan token kepada client
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
        ], 200);
    }
}           
