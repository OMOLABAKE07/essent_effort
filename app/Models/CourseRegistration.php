<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

class CourseRegistration extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['result', 'subject'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function result()
    {
        return $this->hasOne(Result::class, 'course_reg_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class, 'registration_id', 'id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::created(function () {
            $route = Route::current();
            $controllerAction = $route->getAction();
            $controller = $controllerAction['controller'];

            $school = School::where('school_code', 'C14005')->first();

            if($school) {
                $data = [
                    'School' => $school->school_name,
                    'Controller' => $controller
                ];

                Log::channel('coursereg')->info('Course Registration created with details: ', ['data' => $data]);
            }
        });

        static::deleted(function () {
            $route = Route::current();
            $controllerAction = $route->getAction();
            $controller = $controllerAction['controller'];
            $method = $controllerAction['method'];

            $school = School::where('school_code', 'C14005')->first();

            if($school) {
                $data = [
                    'School' => $school->school_name,
                    'Controller' => $controller
                ];
                
                Log::channel('coursereg')->info('Course Registration deleted with details: ', ['data' => $data]);
            }
        });
    }
}
