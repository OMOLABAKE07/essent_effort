<?php
namespace App\Services\Payments;

interface GatewayInterface
{
    public function initiatePayment($payment_parameters);


    public function requeryPayment($payment_parameters);
}
