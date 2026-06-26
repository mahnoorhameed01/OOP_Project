<?php

namespace App\Adapters;
use App\Interfaces\PaymentGateway;
use App\ThirdParties\JazzCash;

class JazzCashAdapter implements PaymentGateway
{
    /**
     * Create a new class instance.
     */
    public function __construct(private JazzCash $jazzCash)
    {
        //
    }

    public function pay($amount){
        return $this->jazzCash->processPayment($amount);
    }
}
