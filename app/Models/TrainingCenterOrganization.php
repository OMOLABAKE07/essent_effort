<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingCenterOrganization extends Model
{
    use HasFactory;
    protected $cast = [
        'facilities' => 'array',
    ];
}
