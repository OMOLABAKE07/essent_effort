<?php

namespace App\Jobs;

use GuzzleHttp\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendBulkWhatsAppMessages implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $receivers;

    /**
     * Create a new job instance.
     */
    public function __construct(array $receivers)
    {
        $this->receivers = $receivers;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $client = new Client();
        $apiUrl = config('services.wati.api_url') . '/sendTemplateMessages';
        $apiToken = config('services.wati.api_token');

        $payload = [
            'template_name' => 'test2',
            'broadcast_name' => 'Edutams' . time(),
            'receivers' => $this->receivers,
        ];

        try {
            $response = $client->request('POST', $apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiToken,
                    'Content-Type' => 'application/json-patch+json',
                ],
                'json' => $payload,
            ]);

            // \Log::info('Bulk WhatsApp messages sent: ' . $response->getBody());
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            // \Log::error('Failed to send bulk WhatsApp messages: ' . $e->getMessage());
            if ($e->getResponse()->getStatusCode() == 429) {
                // \Log::warning('Rate limit hit, retrying after delay');
                sleep(5);
                $this->handle();
            }
        }
    }
}
