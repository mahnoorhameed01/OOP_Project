<?php

namespace App\Enums;

enum Status : string
{
    case Active = 'Active';
    case Paused = 'Paused';
    case Terminated = 'Terminated';

     public function label(): string {
        return match($this) {
            self::Active => 'In Active State',
            self::Paused => 'In Paused State',
            self::Terminated => 'In terminated State',
        };
    }
}


