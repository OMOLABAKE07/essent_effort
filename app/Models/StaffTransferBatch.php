<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffTransferBatch extends Model
{
    use HasFactory;
    protected $guarded = [];


    protected $casts = [
        'transfer_date' => 'datetime: m, Y', // Cast 'created_at' as a Carbon instance
    ];
}
