<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultPayment extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function payment_schedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }

    public function session_term()
    {
        return $this->belongsTo(SessionTerm::class);
    }
}
