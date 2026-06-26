<?php

namespace App\ThirdParties;

class EaisyPaisa
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function makePayment($amount){
        return 'Easy Paisa Payment';
    }
}
