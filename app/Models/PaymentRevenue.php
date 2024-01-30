<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentRevenue extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['PaymentGateway'];

    public function PaymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function paymentSchedules()
    {
        return $this->hasMany(PaymentSchedule::class);
    }
}
