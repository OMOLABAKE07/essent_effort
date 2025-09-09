<?php

namespace App\Http\Controllers;

use App\Jobs\SendBulkWhatsAppMessages;
use Carbon\Carbon;
use GuzzleHttp\Client;
// use GuzzleHttp\Client;

use Illuminate\Http\Request;

class WhatsappMessageController extends Controller
{
    
    public function sendBulkWhatsappMessages()
    {
        // Fetch today's attendance records
        $date = Carbon::today()->format('Y-m-d');
        $attendances = [
            [
                'student' => [
                    'student_name' => 'Tayo',
                    'parent_name' => 'Adegboyega',
                    'parent_phone' => '07039092027',
                    'subject1_topic' => 'Present',
                    'subject2_topic' => 'Good',
                ],
            ]
        ];

        $receivers = [];
        foreach ($attendances as $attendance) {
            $student = $attendance['student'] ?? null;
            if ($student && !empty($student['parent_phone'])) {
                $phone = $this->formatPhoneNumber($student['parent_phone']);
                if ($phone) {
                    $receivers[] = [
                        'whatsappNumber' => $phone,
                        'customParams' => [
                            ['name' => 'Name', 'value' => $student['parent_name']],
                            ['name' => 'Topic', 'value' => $student['subject1_topic']],
                            ['name' => 'Topic', 'value' => $student['subject2_topic']],
                        ],
                    ];
                }
            }
        }

        $chunks = array_chunk($receivers, 1000);
        foreach ($chunks as $chunk) {
            SendBulkWhatsAppMessages::dispatch($chunk);
        }

        return response()->json([
            'message' => 'Bulk messages queued for sending',
            'total_receivers' => count($receivers),
            'chunks' => count($chunks),
        ]);
    }

    private function formatPhoneNumber($phone)
    {
        $phone = trim($phone);
        if (!preg_match('/^\+\d{10,15}$/', $phone)) {
            if (preg_match('/^0\d{10}$/', $phone)) {
                return '+234' . substr($phone, 1);
            }
            \Log::warning("Invalid phone number format: $phone");
            return null;
        }
        return $phone;
    }
}
