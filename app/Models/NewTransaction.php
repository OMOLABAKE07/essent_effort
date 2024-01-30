<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewTransaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['payment_schedule', 'payer', 'pay_for'];

    public function payment_schedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }


    public function payer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public function pay_for()
    {
        return $this->belongsTo(User::class, 'paid_for', 'id');
    }
}
