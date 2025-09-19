<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id', 'teacher_comment', 'admin_comment'
    ];
}
