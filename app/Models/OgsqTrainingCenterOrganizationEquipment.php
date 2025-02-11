<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OgsqTrainingCenterTradeSelection extends Model
{
    use HasFactory;


    protected $cast = [
        'skill_area_qualifications' => 'array',
    ];
}
