<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;

class BestSchoolAward extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'best_school_awards';
    protected $casts = [
        'award_recognition'=>'array', 
    ];
    public $incrementing = false;
}
