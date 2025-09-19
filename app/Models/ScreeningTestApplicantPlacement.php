<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ScreeningTestApplicantPlacement extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['class_school', 'previous_school', 'school_placed', 'admission', 'user'];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function previous_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'prev_school_id', 'id');
    }

    public function school_placed(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_placed', 'id');
    }
    
    public function secondarySchool() :BelongsTo
    {
      return $this->belongsTo(School::class, 'school_placed', 'id')->with('placementQuotas');
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }

    public function class_school(): BelongsTo
    {
        return $this->belongsTo(ClassSchool::class);
    }
}
