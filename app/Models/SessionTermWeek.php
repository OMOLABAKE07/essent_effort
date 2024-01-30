<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SessionTermWeek extends Model
{
    use HasFactory;

    // use LogsActivity;
    //
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $fillable = [
        'id', 'week_id',  'session_term_id', 'start_date', 'end_date', 'status',
    ];

    public function week()
    {
        return $this->belongsTo(Week::class, 'week_id', 'id');
    }

    public function session_term()
    {
        return $this->belongsTo(SessionTerm::class, 'session_term_id', 'id');
    }
}
