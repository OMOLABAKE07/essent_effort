<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\School;

class PopulateV2StudentNullReg implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct() {}

    public function handle()
    {
        try {
            $baseUrl = config('services.V2_BASE_URL');
            $studentsUrl = "{$baseUrl}ogsera/student-without-reg-class-arm";

            $response = Http::get($studentsUrl);

            if (!$response->successful()) {
                Log::error("Failed to fetch student data from V2 API", ['status' => $response->status()]);
                return;
            }

            $result = $response->json();
            Log::info(['API Response' => $result]);

            // Handle different response structures
            if (isset($result['student']['data']) && is_array($result['student']['data'])) {
                $students = $result['student']['data'];
            } elseif (isset($result['data']) && is_array($result['data'])) {
                $students = $result['data'];
            } elseif (isset($result['student']) && is_array($result['student'])) {
                $students = $result['student'];
            } else {
                Log::info("No student data found in API response.");
                return;
            }

            if (empty($students)) {
                Log::info("No student data to process.");
                return;
            }

            foreach ($students as $student) {
                Log::info(['Processing student' => $student]);

                // Find the school by school_code
                $school = School::where('school_code', $student['school_code'])->first();

                if (!$school) {
                    Log::warning("School not found for code: " . $student['school_code']);
                    continue;
                }
                $session_name = $student['session_name'];
                $term_name = $student['term_name'];
                $user_id = $student['user_id'];

                // Add school classes detail to the data
                $student['class_detail'] = $this->get_student_class_sess_term_reg($school->id, $session_name, $term_name, $user_id);
                // // Send data to V2 API to populate null registration
                $postUrl = "{$baseUrl}ogsera/populate-null-registration";
                $postResponse = Http::post($postUrl, ['data' => $student]);

                // Log::info('Populate V2 student null registration response', [
                //     'school_code' => $student['school_code'],
                //     'response_status' => $postResponse->status(),
                //     'response_body' => $postResponse->json()
                // ]);
            }
        } catch (\Throwable $th) {
            // Log::error("Error populating V2 student null registrations", [
            //     'message' => $th->getMessage(),
            //     'trace' => $th->getTraceAsString()
            // ]);
        }
    }

    /**
     * Get all classes with description for a school.
     */
    private function get_student_class_sess_term_reg($school_id, $session_name, $term_name, $user_id)
    {
        $student_class = DB::table('registrations as reg')
            ->join('session_terms as st', 'st.id', '=', 'reg.session_term_id')
            ->join('sessions as ss', 'ss.id', '=', 'st.session_id')
            ->join('terms as tm', 'tm.id', '=', 'st.term_id')
            ->join('class_schools as cs', 'cs.id', '=', 'reg.class_school_id')
            ->join('class_descriptions as cd', 'cd.id', '=', 'cs.class_description_id')
            ->join('class_programmes as cp', 'cp.id', '=', 'cd.class_programme_id')
            ->join('programmes as p', 'p.id', '=', 'cp.programme_id')
            ->join('classes as c', 'c.id', '=', 'cp.classes_id')
            ->select(
                'c.v2_class_id AS v2_class_id',
                'p.v2_programme_id AS v2_programme_id',
                'cd.name AS cd_name',
                'ss.session_name as session_name',
                'tm.term_name as term_name',
                'ss.v2_session_id as v2_session_id',
                'st.v2_session_term_id as v2_session_term_id'
            )
            ->where([
                'cs.school_id' => $school_id,
                'tm.term_name' => $term_name,
                'ss.session_name' => $session_name,
                'reg.user_id' => $user_id
            ])
            ->get();



        return $student_class;
    }
}
