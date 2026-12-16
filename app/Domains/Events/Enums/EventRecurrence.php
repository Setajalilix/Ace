<?php

namespace App\Domains\Events\Enums;

enum EventRecurrence: string
{
    case None = 'none';
    case Daily = 'daily';
    case Weekly = 'weekly';
    case Weekdays = 'weekdays';
    case Monthly = 'monthly';

    public function label(): string
    {
        return match ($this) {
            self::None => 'تکرار نمی‌شود',
            self::Daily => 'هر روز',
            self::Weekly => 'هر هفته',
            self::Weekdays => 'روزهای کاری (شنبه تا چهارشنبه)',
            self::Monthly => 'هر ماه',
        };
    }
}
