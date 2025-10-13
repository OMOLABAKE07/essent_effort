<?php

namespace App\Models;

use App\Models\Attendance\Attendance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Attendance\AttendanceAffectivePsychomotor;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Jobs\UpdateV2RegistrationTableJob;

class Registration extends Model
{
    use HasFactory;


    protected $with = ['class_school', 'user', 'school', 'subjects', 'session_term', 'next_class'];
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }


    public function class_school()
    {
        return $this->belongsTo(ClassSchool::class);
    }
    // public function next_class_school()
    // {
    //     return $this->belongsTo(ClassSchool::class, 'next_class_school');
    // }

    public function next_class()
    {
        return $this->belongsTo(ClassSchool::class);
    }

    public function subjects()
    {
        return $this->hasMany(CourseRegistration::class, 'registration_id', 'id');
    }


    public function subject_registration()
    {
        return $this->hasMany(CourseRegistration::class, 'registration_id', 'id');
    }



    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'registration_id');
    }


    public function session_term()
    {
        return $this->belongsTo(SessionTerm::class);
    }


    public function attendanceAffectivePsychomotor()
    {
        return $this->belongsTo(AttendanceAffectivePsychomotor::class, 'id', 'registration_id');
    }

    public function studentGuardian(): HasMany
    {
        return $this->hasMany(GuardianWard::class, 'student_ward_user_id', 'user_id');
    }


    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::created(function ($registration) {
            // Student::where('user_id', $registration->user_id)->update(
            //     ['school_id' => $registration->school_id]
            // );
            $student = Student::where('user_id', $registration->user_id)->first();

            if ($student) {
                $student->school_id =  $registration->school_id;
                $student->save(); // This will trigger the updated event
            }

            // Dispatch the job to update V2 registration table
            // UpdateV2RegistrationTableJob::dispatch($registration)->delay(now()->addSeconds(2));
            // update_v2_registration_table($registration);
        });


        static::updated(function ($registration) {
            // Student::where('user_id', $registration->user_id)->update(
            //     ['school_id' => $registration->school_id]
            // );

            $student = Student::where('user_id', $registration->user_id)->first();

            if ($student) {
                $student->school_id = $registration->school_id;
                $student->save(); // This will trigger the updated event
            }
            // update_v2_registration_table($registration);

            // Dispatch the job to update V2 registration table
            // UpdateV2RegistrationTableJob::dispatch($registration)->delay(now()->addSeconds(2));
        });
    }
}
