<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolCatchementArea extends Model
{
    use HasFactory;

    protected $with = ['secondarySchool'];
    protected $guarded = [];

    public function secondarySchool()
    {
        return $this->belongsTo(School::class, 'sec_sch_id', 'id');
    }
}
