<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentName extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function PaymentRevenues()
    {
        return $this->hasMany(PaymentRevenue::class);
    }

    public function paymentSchedules()
    {
        return $this->morphMany(PaymentSchedule::class, 'payment_schedulable');
    }

}
