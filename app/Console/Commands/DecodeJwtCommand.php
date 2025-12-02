<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class DecodeJwtCommand extends Command
{
    protected $signature = 'jwt:decode {token}';
    protected $description = 'Decode a JWT using the public key';

    // public function handle()
    // {
    //     $token = $this->argument('token');

    //     $publicKeyPath = env('');

    //     if (!file_exists($publicKeyPath)) {
    //         $this->error("Public key not found at: {$publicKeyPath}");
    //         return 1;
    //     }

    //     $publicKey = file_get_contents($publicKeyPath);

    //     try {
    //         $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));
    //         $this->info(json_encode($decoded, JSON_PRETTY_PRINT));
    //     } catch (\Throwable $e) {
    //         $this->error("Failed to decode JWT: " . $e->getMessage());
    //         return 1;
    //     }

    //     return 0;
    // }
}
