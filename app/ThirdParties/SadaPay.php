<?php

namespace App\ThirdParties;

class SadaPay
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function executePayment($amount){
        return 'Sada Pay Payment';
    }
}
