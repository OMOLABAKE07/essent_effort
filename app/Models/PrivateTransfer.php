<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrivateTransfer extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $casts = [
        "comment" => 'array'
    ];

    public function previous_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'prev_sch_id', 'id');
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'sch_id', 'id');
    }

    public function session_term()
    {
        return $this->belongsTo(SessionTerm::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function class_school()
    {
        return $this->belongsTo(ClassSchool::class);
    }
}
