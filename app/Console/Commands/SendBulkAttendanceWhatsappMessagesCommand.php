<?php

namespace App\Console\Commands;

use App\Jobs\SendBulkWhatsAppMessages;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendBulkAttendanceWhatsappMessagesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'whatsapp:send-bulk-attendance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Normally you’d fetch real attendance data from DB
        $date = Carbon::today()->format('Y-m-d');
        $attendances = [
            [
                'student' => [
                    'student_name' => 'Tayo',
                    'parent_name' => 'Adegboyega',
                    'parent_phone' => '08141207852',
                    'status' => 'Present',
                ],
            ],
            [
                'student' => [
                    'student_name' => 'Esther',
                    'parent_name' => 'Bamgbose',
                    'parent_phone' => '08067799002',
                    'status' => 'Absent',
                ],
            ],
            [
                'student' => [
                    'student_name' => 'Temitope',
                    'parent_name' => 'Famakinwa',
                    'parent_phone' => '07039092027',
                    'status' => 'Present',
                ],
            ],
            [
                'student' => [
                    'student_name' => 'Adedayo',
                    'parent_name' => 'Sule-Odu',
                    'parent_phone' => '08074000367',
                    'status' => 'Present',
                ],
            ],
            // [
            //     'student' => [
            //         'student_name' => 'Nimot',
            //         'parent_name' => 'Dr. Adenubi',
            //         'parent_phone' => '08058684616',
            //         'status' => 'Present',
            //     ],
            // ],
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
                            ['name' => 'name', 'value' => $student['parent_name']],
                            ['name' => 'student_name', 'value' => $student['student_name']],
                            ['name' => 'status', 'value' => $student['status']],
                        ],
                    ];
                }
            }
        }

        $chunks = array_chunk($receivers, 1000);
        foreach ($chunks as $chunk) {
            SendBulkWhatsAppMessages::dispatch($chunk);
        }

        $this->info("Bulk messages queued. Total receivers: " . count($receivers));
    }

    private function formatPhoneNumber($phone)
    {
        $phone = trim($phone);
        if (!preg_match('/^\+\d{10,15}$/', $phone)) {
            if (preg_match('/^0\d{10}$/', $phone)) {
                return '+234' . substr($phone, 1);
            }
            // \Log::warning("Invalid phone number format: $phone");
            return null;
        }
        return $phone;
    }
}
