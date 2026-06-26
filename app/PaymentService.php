<?php

namespace App;

class PaymentService
{
    /**
     * Create a new class instance.
     */
    public function __construct(PaymentPaymentFactory $paymentFactory)
    {
        $this->paymentFactory = $paymentFactory;
    }

    public function processPayment(string $paymentType, $amount){
       return $this->paymentFactory->make($paymentType, $amount)->pay($amount);
    }
}
