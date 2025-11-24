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
            // Accept token from both form-data and JSON body
            $token = $request->input('token') ?? $request->json('token');

            if (!$token || empty(trim($token))) {
                Log::warning("SSO token missing or empty", [
                    'headers' => $request->headers->all(),
                    'body'    => $request->getContent()
                ]);
                return response()->json(['error' => 'Token missing'], 400);
            }

            // === PUBLIC KEY LOADING – SAFE & INSIDE TRY ===
            $publicKeyPath = env('SSO_PUBLIC_KEY_PATH');

            if (!$publicKeyPath) {
                Log::error("SSO_PUBLIC_KEY_PATH is not set in .env file");
                return response()->json(['error' => 'Server configuration error: SSO_PUBLIC_KEY_PATH not set'], 500);
            }

            $fullPath = base_path($publicKeyPath);

            if (!file_exists($fullPath)) {
                Log::error("SSO public key file not found", ['path' => $fullPath]);
                return response()->json([
                    'error' => 'Public key file not found',
                    'path'  => $publicKeyPath
                ], 500);
            }

            $publicKey = file_get_contents($fullPath);

            if ($publicKey === false) {
                Log::error("Failed to read SSO public key file", ['path' => $fullPath]);
                return response()->json(['error' => 'Failed to read public key'], 500);
            }

            // === DECODE JWT ===
            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));

            Log::info("SSO token validated successfully", [
                'user_unique_id' => $decoded->user_unique_id ?? null,
                'email'          => $decoded->email ?? null,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Token validated successfully',
                'user'    => (array) $decoded
            ], 200);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            Log::warning("SSO JWT signature invalid", ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Invalid signature'], 401);
        } catch (\Firebase\JWT\ExpiredException $e) {
            Log::warning("SSO JWT expired", ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Token expired'], 401);
        } catch (\Firebase\JWT\BeforeValidException $e) {
            Log::warning("SSO JWT used before valid time", ['message' => $e->getMessage()]);
            return response()->json(['error' => 'Token not yet valid'], 401);
        } catch (\Throwable $e) {
            // This catches TypeError, InvalidArgumentException, everything
            Log::error("SSO token validation failed: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error'   => 'Invalid token',
                'details' => $e->getMessage()
            ], 400);
        }
    }
}
