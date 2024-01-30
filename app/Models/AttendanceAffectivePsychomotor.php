<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceAffectivePsychomotor extends Model
{
    use HasFactory;

    protected $table = "attendance_affective_psychomotor";

    protected $fillable = [
        'student_id', 'week_term_id', 'affective' , 'psychomotor', 'average_domain'
    ];
}
