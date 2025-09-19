<?php

namespace App\Models\Attendance;

use Illuminate\Database\Eloquent\Model;

class AttendanceAffectivePsychomotor extends Model
{
    //
    protected $table = "attendance_affective_psychomotor";

    protected $fillable = [
        'student_id', 'week_term_id', 'affective' , 'psychomotor'
    ];

    protected $casts = [
        'psychomotor' => 'array',
        'affective' => 'array',
    ];

    public function student()
    { 
        return $this->belongsTo(Registration::class, 'student_id', 'id');
    }
}
