<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonNote extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function subjectTeacher()
    {
        return $this->belongsTo(SubjectTeacher::class ,'subject_teacher_id', 'id');
    }

    /**
     * Get all of the lesson note student ratings.
     */
    public function UserRatings()
    {
        return $this->morphMany(UserRating::class, 'ratingable');
    }

    /**
     * Get all of the lesson note student performance.
     */
    public function UserMonitor()
    {
        return $this->morphMany(UserMonitor::class, 'monitorable');
    }

    /**
     * Get all of the lesson note chats.
     */
    public function forumChats()
    {
        return $this->morphMany(ForumChat::class, 'chatable');
    }
}
