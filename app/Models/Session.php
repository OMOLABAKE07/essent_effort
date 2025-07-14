<?php

namespace App\Models;

use App\Models\Term;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Session extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function terms()
    {
        return $this->belongsToMany(Term::class, 'session_terms', 'session_id', 'term_id')->withPivot('status', 'id');
    }
}