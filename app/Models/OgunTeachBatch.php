<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OgunTeachBatch extends Model
{
    use HasFactory;
    protected $guarded = [];


    public function qualifications()
    {
        return $this->hasMany(TeachQualification::class, 'batch_id');
    }

}
