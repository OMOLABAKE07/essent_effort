<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommentBank extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function commentGrade()
    {
        return $this->belongsTo(CommentGrades::class, 'comment_grade_id');
    }
}
