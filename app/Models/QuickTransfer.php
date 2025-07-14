<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuickTransfer extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['from_school', 'to_school', 'user', 'session_term'];


    public function from_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'from', 'id');
    }

    public function to_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'to', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function session_term()
    {
        return $this->belongsTo(SessionTerm::class);
    }
    

}
