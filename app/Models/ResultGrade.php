<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ResultGrade extends Model
{
    use HasFactory;
    

    protected $fillable = [
        'min_score', 'max_score', 'grade', 'division_id',
        'remark', 'session_term_id', 'status', 'point'
    ];
}
