<?php

namespace App\Domains\Journal\Enums;

enum JournalType: string
{
    case Morning = 'morning';
    case Evening = 'evening';
    case Custom = 'custom';

    public function label(): string
    {
        return match ($this) {
            self::Morning => 'ژورنال صبح',
            self::Evening => 'ژورنال شب',
            self::Custom => 'یادداشت سفارشی',
        };
    }
}
