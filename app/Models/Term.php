<?php

namespace App\Models;

use App\Models\Session;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Term extends Model
{
    use HasFactory;
  

    public function sessions()
    {
        return $this->belongsToMany(Session::class, 'session_terms', 'term_id', 'session_id')->withPivot('status');
    }
}
