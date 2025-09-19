<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ResumptionClosingDate extends Model
{
    use HasFactory; 
   
    protected $fillable = [
        'id', 'session_term_id', 'resumption_date', 'closing_date', 'days_school_open'
    ];
}
