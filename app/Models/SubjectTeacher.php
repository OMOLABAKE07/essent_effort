<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SubjectTeacher extends Model
{
    use HasFactory;
    // use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;


    public function getDescriptionForEvent(string $eventName): string
    {
        return "Allocation of Subject Teachers is {$eventName}";
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function sessionTerm()
    {
        return $this->belongsTo(SessionTerm::class, 'session_term_id');
    }

    public function programme()
    {
        return $this->belongsTo(Programme::class, 'programme_id');
    }

    public function classSchool()
    {
        return $this->belongsTo(ClassSchool::class, 'class_school_id');
    }


    public function course_registration()
    {
        return $this->hasMany(CourseRegistration::class, 'subject_id', 'subject_id');
    }

    public function schemeOfWork()
    {
        return $this->belongsTo(SchemeOfWork::class, 'subject_id', 'subject_id');
    }
}
