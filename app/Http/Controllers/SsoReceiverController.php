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
                Log::error("No token received from the SSO app.");
                return response()->json(['error' => 'Token missing'], 400);
            }

            $publicKeyPath = env('SSO_PUBLIC_KEY_PATH');

            if (!$publicKeyPath) {
                return response()->json(['error' => 'SSO_PUBLIC_KEY_PATH not set in .env'], 500);
            }

            $fullPath = base_path($publicKeyPath);

            if (!file_exists($fullPath)) {
                Log::error("Public key file not found: {$fullPath}");
                return response()->json(['error' => 'Public key file not found on server'], 500);
            }

            $publicKey = file_get_contents($fullPath);

            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));

            Log::info("Successfully decoded SSO token", (array)$decoded);

            return response()->json([
                'status'  => 'success',
                'decoded' => $decoded
            ]);
        } catch (\Throwable $e) {                 
            // This catches TypeError, JWT exceptions, everything
            Log::error("SSO decode error: " . $e->getMessage() . "\n" . $e->getTraceAsString());

            return response()->json([
                'error'   => 'Invalid token',
                'details' => $e->getMessage()
            ], 400);
        }
    }
}
