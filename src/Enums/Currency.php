<?php

namespace Alouspike\CmiPayment\Enums;

enum Currency: string
{
    case MAD = '504';
    case EUR = '978';
    case USD = '840';
    case GBP = '826';

    public function label(): string
    {
        return match ($this) {
            self::MAD => 'Moroccan Dirham',
            self::EUR => 'Euro',
            self::USD => 'US Dollar',
            self::GBP => 'British Pound',
        };
    }
}
