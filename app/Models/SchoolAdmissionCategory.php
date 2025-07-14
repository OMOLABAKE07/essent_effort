<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolAdmissionCategory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function schools()
    {
        return $this->belongsTo(School::class);
    }
}
