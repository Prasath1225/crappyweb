<?php

namespace App\Http\Controllers\Challenges;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtController extends Controller
{
    private string $secret = 'weak_secret_123'; // VULNERABILITY: weak, hardcoded secret

    public function token(Request $request)
    {
        $user = auth()->user();
        $payload = [
            'iss' => 'crappyweb',
            'iat' => time(),
            'exp' => time() + 3600,
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->hasRole('admin') ? 'admin' : 'user',
        ];

        $token = JWT::encode($payload, $this->secret, 'HS256');

        return response()->json([
            'token' => $token,
            'note' => 'Use this token as: Authorization: Bearer <token>',
        ]);
    }

    public function profile(Request $request)
    {
        $authHeader = $request->header('Authorization', '');
        $token = str_replace('Bearer ', '', $authHeader);

        if (!$token) {
            return response()->json(['error' => 'No token provided'], 401);
        }

        try {
            // VULNERABILITY: accepts alg:none — no algorithm pinning
            $parts = explode('.', $token);
            if (count($parts) !== 3) {
                return response()->json(['error' => 'Invalid token format'], 401);
            }

            $header = json_decode(base64_decode(strtr($parts[0], '-_', '+/')), true);
            $alg = $header['alg'] ?? 'HS256';

            if (strtolower($alg) === 'none') {
                // VULNERABILITY: accepting algorithm "none" without signature
                $payload = json_decode(base64_decode(strtr($parts[1], '-_', '+/')), true);
                $userId = $payload['user_id'] ?? null;
                $role = $payload['role'] ?? 'user';
            } else {
                $decoded = JWT::decode($token, new Key($this->secret, 'HS256'));
                $userId = $decoded->user_id;
                $role = $decoded->role ?? 'user';
            }

            $user = \App\Models\User::find($userId);
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            $response = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role,
            ];

            if ($role === 'admin') {
                $response['flag'] = $user->getDynamicFlag('a02-jwt-none');
                $response['secret_flag'] = $user->secret_flag;
            }

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid token: ' . $e->getMessage()], 401);
        }
    }
}
