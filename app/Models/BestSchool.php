<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BestSchool extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'best_schools';
    public $incrementing = false;
    protected $casts = [
        'award_recognition'=>'array'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($best_schools) {
            $best_schools->id = Uuid::uuid4();
        });        
    }
}
