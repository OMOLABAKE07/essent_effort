<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }
    public function quizDuration()
    {
        return $this->hasMany(quizDuration::class);
    }

    public function quizTimeSpent()
    {
        return $this->hasMany(QuizTimeSpent::class);
    }

    public function quizSesTerm()
    {
        return $this->belongsTo(SessionTerm::class, 'session_term_id','id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function QuizRatings()
    {
        return $this->morphMany(UserRating::class, 'ratingable');
    }

    public function quizAnalytics()
    {
        return $this->hasMany(QuizAnalytic::class);
    }
}
