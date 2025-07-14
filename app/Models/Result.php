<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Result extends Model
{
    use HasFactory;
    // use LogsActivity;

    protected $fillable = [
        'user_id', 'session_term_id', 'course_reg_id', 'class_pos',
        'ca', 'exam_score', 'status', 'submit_status', 'spa_approval',
        'principal_approval', 'ca_total', 'overall_total', 'arm_pos',
        'third_term_class_pos', 'third_term_arm_pos', 'overall_third_term_total',
        'third_term_score', 'second_term_score','first_term_score'
    ];

    public function courseRegistration(){
        return $this->belongsTo(CourseRegistration::class,);
    }


    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::created(function ($result) {
           if($result->wasChanged('ca')){

           }
        });

        static::updating(function($result){
            if($result->wasChanged('ca')){

            }
        });
    }
}
