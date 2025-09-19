<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultPromotion extends Model
{
    use HasFactory;

    protected $guarded=[];
    protected $with = ['session', 'programme'];

    public function programme()
    {
        return $this->belongsTo(Programme::class, 'programme_id', 'id');
    }

    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id', 'id');
    }
}
