<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAreaPayment extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['payment_schedule'];

    public function payment_schedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }

    public function skill_area()
    {
        return $this->belongsTo(SkillAreaSector::class);
    }
}
