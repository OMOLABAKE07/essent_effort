<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TeacherSchool extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['user'];

    // For Teachers Analytics
    public function subject_teachers()
    {
        return $this->hasMany(SubjectTeacher::class, 'user_id', 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public static function boot()
    {
        parent::boot();

        static::updating(function ($instance) {

            if ($instance->isDirty('school_id')) {
                $userId = $instance->user_id;
                $oldSchoolId = $instance->getOriginal('school_id');
                $newSchoolId = $instance->school_id;
                $sessionTermId = $instance->session_term_id;

                static::syncSchoolIdWithV2($userId, $oldSchoolId, $newSchoolId, $sessionTermId);
            }
        });
    }

    /**
     * Sync teacher school assignment with V2 database using HTTP requests to external URL
     */
    protected static function syncSchoolIdWithV2($userId, $oldSchoolId, $newSchoolId, $sessionTermId)
    {
        try {
            $oldSchool = DB::table('schools')
                ->where('id', $oldSchoolId)
                ->select('school_code')
                ->first();

            $newSchool = DB::table('schools')
                ->where('id', $newSchoolId)
                ->select('school_code')
                ->first();

            if ($oldSchool && $newSchool) {
                $sessionTerm = DB::table('session_terms')
                    ->join('sessions', 'sessions.id', '=', 'session_terms.session_id')
                    ->join('terms', 'terms.id', '=', 'session_terms.term_id')
                    ->where('session_terms.id', $sessionTermId)
                    ->select('sessions.session_name', 'terms.term_name')
                    ->first();

                if ($sessionTerm) {
                    DB::table('teachers')
                        ->where('user_id', $userId)
                        ->update(['school_id' => $newSchoolId]);

                    $data = [
                        'user_id'        => $userId,
                        'old_school_code' => $oldSchool->school_code,
                        'new_school_code' => $newSchool->school_code,
                        'session_name'   => $sessionTerm->session_name,
                        'term_name'      => $sessionTerm->term_name,
                    ];


                    $response = Http::withoutVerifying()->post(
                        config('services.V2_BASE_URL') . 'update_teacher_posting',
                        $data
                    );

                    // Check success
                    if (!$response->successful()) {
                        // Log::error('Failed to sync teacher school_id with external API: ' . $response->body());
                    }
                }
            }
        } catch (\Exception $e) {
            // Log::error('Exception during teacher school_id sync: ' . $e->getMessage());
        }
    }
}
