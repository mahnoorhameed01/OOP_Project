<?php

namespace App\Enums;

enum PaymentTypes: string
{
    case JAZZCASH = 'jazzcash';

    case SADAPAY = 'sadapay';

    case EAISYPAISA = 'easypaisa';
}
