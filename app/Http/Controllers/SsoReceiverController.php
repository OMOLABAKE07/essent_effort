<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;

class SsoReceiverController extends Controller
{
    public function receive(Request $request)
    {
        try {
            $token = $request->token;

            if (!$token) {
                Log::error("⚠️ No token received from the SSO app.");
                return response()->json(['error' => 'Token missing'], 400);
            }

            $publicKeyPath = env('SSO_PUBLIC_KEY_PATH');
            $publicKey = file_get_contents(base_path($publicKeyPath));

            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));

            Log::info("🟢 Successfully decoded SSO token", (array)$decoded);

            return response()->json([
                'status'  => 'success',
                'decoded' => $decoded
            ]);
        } catch (\Exception $e) {
            Log::error("❌ SSO decode error: " . $e->getMessage());

            return response()->json([
                'error'   => 'Invalid token',
                'details' => $e->getMessage()
            ], 400);
        }
    }
}
