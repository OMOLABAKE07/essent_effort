<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffTransfer extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id', 'id');
    }

    public function old_school()
    {
        return $this->belongsTo(School::class, 'old_school', 'id');
    }

    public function new_school()
    {
        return $this->belongsTo(School::class, 'new_school', 'id');
    }

    public function transfer_batch()
    {
        return $this->belongsTo(StaffTransferBatch::class, 'staff_transfer_batch_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'user_id', 'user_id');
    }
}
