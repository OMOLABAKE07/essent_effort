<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultAffective extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'status', 'session_term_id'
    ];
}
