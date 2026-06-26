<?php

namespace App\Adapters;
use App\Interfaces\PaymentGateway;
use App\ThirdParties\EaisyPaisa;

class EaisyPaisaAdapter implements PaymentGateway
{
    /**
     * Create a new class instance.
     */
    public function __construct(private EaisyPaisa $eaisyPaisa)
    {
        //
    }

    public function pay($amount){
        return $this->eaisyPaisa->makePayment($amount);
    }
}
