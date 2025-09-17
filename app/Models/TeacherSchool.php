<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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
                
                $v2OldSchool = DB::connection('essential_v2')->table('schools')
                    ->where('school_code', $oldSchool->school_code)
                    ->select('id')
                    ->first();
                
                $v2NewSchool = DB::connection('essential_v2')->table('schools')
                    ->where('school_code', $newSchool->school_code)
                    ->select('id')
                    ->first();
                
                if ($v2OldSchool && $v2NewSchool) {
                    $sessionTerm = DB::table('session_terms')
                        ->join('sessions', 'sessions.id', '=', 'session_terms.session_id')
                        ->join('terms', 'terms.id', '=', 'session_terms.term_id')
                        ->where('session_terms.id', $sessionTermId)
                        ->select('sessions.session_name', 'terms.term_name')
                        ->first();
                    
                    if ($sessionTerm) {
                        $v2SessionTerm = DB::connection('essential_v2')->table('session_terms as st')
                            ->join('school_sessions as s', 's.id', '=', 'st.session_id')
                            ->join('terms as t', 't.id', '=', 'st.term_id')
                            ->where('s.session_name', $sessionTerm->session_name)
                            ->where('t.term_name', $sessionTerm->term_name)
                            ->select('st.id as session_term_id')
                            ->first();
                        
                        if ($v2SessionTerm) {
                            DB::connection('essential_v2')->table('teacher_postings')
                                ->where('user_id', $userId)
                                ->where('school_id', $v2OldSchool->id)  
                                ->update([
                                    'school_id' => $v2NewSchool->id,  
                                    'start_session_term_id' => $v2SessionTerm->session_term_id
                                ]);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('Failed to sync teacher school_id with v2 database: ' . $e->getMessage());
        }
    }
}