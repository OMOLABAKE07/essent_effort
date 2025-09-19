<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecordedVideo extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function subjectTeacher()
    {
        return $this->belongsTo(SubjectTeacher::class ,'subject_teacher_id', 'id');
    }

    public function schemeOfWork()
    {
        return $this->belongsTo(SchemeOfWork::class ,'scheme_of_work_id', 'id');
    }

    /**
     * Get all of the lesson note student ratings.
     */
    public function UserRatings()
    {
        return $this->morphMany(UserRating::class, 'ratingable');
    }

    public function UserMonitor()
    {
        return $this->morphMany(UserMonitor::class, 'monitorable');
    }
}
