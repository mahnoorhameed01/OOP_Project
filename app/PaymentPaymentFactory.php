<?php

namespace App;
use App\Enums\PaymentTypes;
use App\Interfaces\PaymentGateway;
use App\Adapters\JazzCashAdapter;
use App\Adapters\SadaPayAdapter;
use App\Adapters\EaisyPaisaAdapter;

class PaymentPaymentFactory
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function make(string $paymentType, $amount){
        return match($paymentType){
            PaymentTypes::JAZZCASH->value => new JazzCashAdapter(new ThirdParties\JazzCash()),
            PaymentTypes::SADAPAY->value => new SadaPayAdapter(new ThirdParties\SadaPay()),
            PaymentTypes::EAISYPAISA->value => new EaisyPaisaAdapter(new ThirdParties\EaisyPaisa()),
            default => throw new \Exception('Invalid Payment Type'),
        };
    }
}
