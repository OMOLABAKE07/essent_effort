<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class ExportV2StudentToCurrentTerm implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $students;
    public $type;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($students, $type = null)
    {
        $this->students = $students;
        $this->type = $type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $students = collect($this->students);

        $students->chunk(10)->each(function ($chunk) {
            foreach ($chunk as $student) {
                // Log::info(['fetchedStudentDataByTerm' => $student]);
                // $user_count = User::where([
                //     'lname' => $student->lname,
                //     'mname' => $student->mname,
                //     'fname' => $student->fname,
                //     'sex' => $student->sex,
                //     'dob' => $student->dob
                // ])->count();

                $student->v2_session_id = $student->v2_session_id ?? 1;
                $student->v2_session_term_id = $student->v2_session_term_id ?? 1;
                $student->type = $this->type;


                // if ($user_count <= 1) {
                    $this->sendStudentDataToV2($student);
                // }
            }
        });
    }

    public function sendStudentDataToV2($student)
    {
        $url = config('services.V2_BASE_URL') . 'ogsera/student/single/currentreg';
        $response = Http::post($url, ['data' => $student]);

        Log::info($response->json());
    }
}
