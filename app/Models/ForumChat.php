<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumChat extends Model
{
    use HasFactory;

    protected $guarded = [];
    /**
     * Get the owning chatable model.
     */
    public function chatable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'sender_id', 'id');
    }
}
