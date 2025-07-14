<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['payment_name', 'payment_revenue', 'payment_gateway', 'session'];

    public function payment_name()
    {
        return $this->belongsTo(PaymentName::class);
    }

    public function payment_revenue()
    {
        return $this->belongsTo(PaymentRevenue::class, 'revenue_id');
    }

    public function payment_gateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }
}
