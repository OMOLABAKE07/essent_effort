<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LessonNoteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $lessonnotes;

    public function __construct($lessonnotes)
    {
        $this->lessonnotes = $lessonnotes;
    }

    public function handle()
    {
        $lessonnotes = collect($this->lessonnotes);

        $lessonnotes->chunk(10)->each(function ($chunk) {
            foreach ($chunk as $lessonnote) {
                try {
                    // Log::info(['sending_lessonnote' => $lessonnote]);
                    $this->sendLessonNoteDataToV2($lessonnote);
                } catch (\Throwable $e) {
                    // Prevent job from stopping
                    // Log::error("❌ Error processing lesson note", [
                    //     'lesson_note' => $lessonnote,
                    //     'message' => $e->getMessage(),
                    // ]);
                }
            }
        });
    }

    public function sendLessonNoteDataToV2($lessonnote)
    {
        $url = config('services.V2_BASE_URL') . 'ogsera/lessonote/import';

        try {
            $response = Http::timeout(15)->post($url, ['data' => $lessonnote]);
        } catch (\Throwable $e) {
            // Log::error("❌ API request failed (Network/Timeout)", ['error' => $e->getMessage()]);
            return;
        }

        if ($response->successful()) {

            $data = $response->json();

            if (!is_array($data) || !isset($data['sub_topic_name']) || !isset($data['topic_ref'])) {
                // Log::warning("⚠️ Response missing keys", ['response' => $data]);
                return;
            }

            $updated = DB::table('lesson_notes as ln')
                ->join('scheme_of_works as schm', 'schm.id', '=', 'ln.scheme_of_work_id')
                ->where([
                    ['schm.subtopic', '=', $data['sub_topic_name']],
                    ['schm.topic_reference_id', '=', $data['topic_ref']],
                ])
                ->update(['ln.is_migrated' => 'yes']);

            if ($updated) {
                // Log::info("✅ Lesson Note migration updated successfully", $data);
            } else {
                // Log::warning("⚠️ No matching lesson note found to update", $data);
            }
        } else {
            // Log::error("❌ API responded with error status", ['response' => $response->body()]);
        }
    }
}
