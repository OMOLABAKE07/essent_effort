<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'result_sample', 'enable_ca_report', 'session_term_id', 'division_id'
    ];
}
