<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultMarksConfiguration extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_max_score', 'ca_max_score', 'no_of_ca', 'ca_content', 'session_term_id',
        'division_id', 'max_point'
    ];

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id', 'id');
    }
}
