<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolBuildings extends Model
{
    use HasFactory;
    protected $guarded =[];

    protected $casts = [
        'buildings' => 'array',
        'furnitures' => 'object',
    ];
}
