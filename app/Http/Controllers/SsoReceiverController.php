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
                Log::error("SSO Error: No token received.");
                return response()->json(['error' => 'Token missing'], 400);
            }

            $publicKeyPath = storage_path('oauth/public.pem');

            if (!file_exists($publicKeyPath)) {
                Log::error("SSO Error: Public key not found at {$publicKeyPath}");
                return response()->json(['error' => 'Public key missing'], 500);
            }

            $publicKey = file_get_contents($publicKeyPath);

            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));

            Log::info("SSO Token Successfully Decoded", (array)$decoded);

            return response()->json([
                'status' => 'success',
                'decoded_payload' => $decoded
            ]);
        } catch (\Exception $e) {

            Log::error("SSO JWT Decode Error: " . $e->getMessage());

            return response()->json([
                'error' => 'Invalid or expired token',
                'details' => $e->getMessage()
            ], 400);
        }
    }
}
