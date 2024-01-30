<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BeceApplicantPlacement extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $with = ['previous_school', 'placed_school', 'bece', 'bece.user', 'admission'];


    public function previous_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'prev_sch_id', 'id');
    }

    public function placed_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_placed', 'id');
    }

    public function bece(): BelongsTo
    {
        return $this->belongsTo(NewBece::class, 'bece_id', 'id');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }
}
