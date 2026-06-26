<?php

namespace App\Adapters;
use App\Interfaces\PaymentGateway;
use  App\ThirdParties\SadaPay;

class SadaPayAdapter implements PaymentGateway
{
    /**
     * Create a new class instance.
     */
    public function __construct(private SadaPay $sadaPay)
    {
        //
    }

    public function pay($amount){
        return $this->sadaPay->executePayment($amount);
    }
}
