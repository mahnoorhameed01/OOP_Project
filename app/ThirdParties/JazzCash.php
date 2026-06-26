<?php

namespace App\ThirdParties;

class JazzCash
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function processPayment($amount){
        return 'JazzCash Payment';
    }
}
