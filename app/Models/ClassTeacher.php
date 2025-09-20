<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassTeacher extends Model
{
    use HasFactory;
    
    protected $guarded = [];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function class_school(): BelongsTo
    {
        return $this->belongsTo(ClassSchool::class, 'class_school_id');
    }
    
    public function sessionTerm(): BelongsTo
    {
        return $this->belongsTo(SessionTerm::class, 'session_term_id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($instance) {
          
        });

        static::created(function ($instance) {
            // Mail::to($request->user())
            //     ->queue(new O);
        });

        static::updated(function ($instance) {
            
        });
    }
    
}
