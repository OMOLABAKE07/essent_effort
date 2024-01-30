<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectGroup extends Model
{
    use HasFactory;
    protected $fillable = [
        'name', 'programme_id', 'subject_id', 'status',
        'unit', 'pass_mark'
    ];
}
