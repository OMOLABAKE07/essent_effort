<?php

namespace App\Models\Attendance;

use App\Models\Registration;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    //
    protected $table = "attendances";

    protected $fillable = [
        'registration_id', 'session_term_week_id', 'date', 'content'
    ];
 
    public function student()
    { 
        return $this->belongsTo(Registration::class, 'student_id', 'id');
    }
}
