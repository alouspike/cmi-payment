<?php

namespace Alouspike\CmiPayment\Enums;

enum Language: string
{
    case FR = 'fr';
    case EN = 'en';
    case AR = 'ar';

    public function label(): string
    {
        return match ($this) {
            self::FR => 'Français',
            self::EN => 'English',
            self::AR => 'العربية',
        };
    }
}
