<?php

namespace App\Models;
use Ramsey\Uuid\Uuid;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Award extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'award';
    protected $casts = [
        'position_held_with_date'=>'array', 
        'award_recognition'=>'array', 
    ];

}

