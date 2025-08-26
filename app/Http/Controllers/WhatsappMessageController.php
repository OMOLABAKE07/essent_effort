<?php

namespace App\Http\Controllers;

use App\Jobs\SendBulkWhatsAppMessages;
use Carbon\Carbon;
use GuzzleHttp\Client;
// use GuzzleHttp\Client;

use Illuminate\Http\Request;

class WhatsappMessageController extends Controller
{
    // public function sendBulkAttendanceMessages()
    // {
    //     // Fetch today's attendance records
    //     $date = Carbon::today()->format('Y-m-d');
    //     $attendances = Attendance::whereDate('created_at', $date)->with('student')->get();

    //     // Build receivers array
    //     $receivers = [];
    //     foreach ($attendances as $attendance) {
    //         $student = $attendance->student;
    //         if ($student && $student->parent_phone) {
    //             $phone = $this->formatPhoneNumber($student->parent_phone);
    //             if ($phone) {
    //                 $receivers[] = [
    //                     'whatsappNumber' => $phone,
    //                     'customParams' => [
    //                         ['name' => 'ParentName', 'value' => $student->parent_name],
    //                         ['name' => 'StudentName', 'value' => $student->student_name],
    //                         ['name' => 'Status', 'value' => $attendance->status],
    //                         ['name' => 'Date', 'value' => $date],
    //                     ],
    //                 ];
    //             }
    //         }
    //     }

    //     // Send bulk messages
    //     if (!empty($receivers)) {
    //         $response = $this->sendBulkWhatsAppMessages($receivers);
    //         return response()->json([
    //             'message' => 'Bulk messages sent',
    //             'response' => json_decode($response->getBody(), true),
    //         ]);
    //     }

    //     return response()->json(['message' => 'No valid receivers found']);
    // }

    // private function sendBulkWhatsAppMessages(array $receivers)
    // {
    //     $client = new Client();
    //     $apiUrl = config('services.wati.api_url') . '/sendTemplateMessages';
    //     $apiToken = config('services.wati.api_token');

    //     $payload = [
    //         'template_name' => 'attendance_notification',
    //         'broadcast_name' => 'attendance_broadcast_' . time(),
    //         'receivers' => $receivers,
    //     ];

    //     try {
    //         $response = $client->request('POST', $apiUrl, [
    //             'headers' => [
    //                 'Authorization' => 'Bearer ' . $apiToken,
    //                 'Content-Type' => 'application/json-patch+json',
    //             ],
    //             'json' => $payload,
    //         ]);

    //         \Log::info('Bulk WhatsApp messages sent: ' . $response->getBody());
    //         return $response;
    //     } catch (\GuzzleHttp\Exception\ClientException $e) {
    //         \Log::error('Failed to send bulk WhatsApp messages: ' . $e->getMessage());
    //         if ($e->getResponse()->getStatusCode() == 429) {
    //             \Log::warning('Rate limit hit, consider retrying after delay');
    //         }
    //         throw $e;
    //     }
    // }

    // private function formatPhoneNumber($phone)
    // {
    //     // Ensure phone number is in international format (e.g., +2347039092027)
    //     $phone = trim($phone);
    //     if (!preg_match('/^\+\d{10,15}$/', $phone)) {
    //         if (preg_match('/^0\d{10}$/', $phone)) {
    //             return '+234' . substr($phone, 1); // Adjust for Nigeria
    //         }
    //         \Log::warning("Invalid phone number format: $phone");
    //         return null;
    //     }
    //     return $phone;
    // }








    public function sendBulkWhatsappMessages()
    {
        // Fetch today's attendance records
        $date = Carbon::today()->format('Y-m-d');
        $attendances = [
            // [
            //     'student' => [
            //         'student_name' => 'Jane Doe',
            //         'parent_name' => 'John Doe',
            //         'parent_phone' => '07039092027',
            //     ],
            //     'status' => 'present',
            // ],
            [
                'student' => [
                    'student_name' => 'Jane Doe',
                    'parent_name' => 'John Doe',
                    'parent_phone' => '07039092027',
                    'subject1_topic' => 'Mathematics',
                    'subject2_topic' => 'English',
                ],

            ],
            [
                'student' => [
                    'student_name' => 'Sakiru',
                    'parent_name' => 'hallmadrid',
                    'parent_phone' => '08169453935',
                    'subject1_topic' => 'Mathematics',
                    'subject2_topic' => 'English',
                ],
            ],
            'student' => [
                'student_name' => 'Seun',
                'parent_name' => 'Adebayo',
                'parent_phone' => '07065515542',
                'subject1_topic' => 'Mathematics',
                'subject2_topic' => 'English',
            ],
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
