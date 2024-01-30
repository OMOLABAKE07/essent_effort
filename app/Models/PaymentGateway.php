<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory;
    protected $fillable = [
        "name", "gateway_slug", "public_key", "private_key", "merchant_id", "enc_type"
    ];

    protected $hidden = ["private_key",];

    protected $with = ['PaymentRevenues'];

    public function PaymentRevenues()
    {
        return $this->belongsTo(PaymentRevenue::class);
    }
}
