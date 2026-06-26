<?php

namespace App\Interfaces;

interface PaymentGateway
{
    public const SUCCESS_STATUS = 'success';

    public function pay($amount);
}
