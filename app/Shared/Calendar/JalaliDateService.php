<?php

namespace App\Shared\Calendar;

use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

class JalaliDateService
{
    public function format(Carbon $date, string $format = 'Y/m/d'): string
    {
        return Jalalian::fromCarbon($date)->format($format);
    }

    public function dualFormat(Carbon $date): string
    {
        $jalali = $this->format($date, 'l j F Y');
        $gregorian = $date->copy()->locale('fa')->translatedFormat('l، j F Y');

        return "{$jalali} · {$gregorian}";
    }

    public function gregorianFa(Carbon $date, string $format = 'l، j F Y'): string
    {
        return $date->copy()->locale('fa')->translatedFormat($format);
    }

    public function monthName(Carbon $date): string
    {
        return Jalalian::fromCarbon($date)->format('F Y');
    }

    public function months(): array
    {
        return [
            1 => 'فروردین',
            2 => 'اردیبهشت',
            3 => 'خرداد',
            4 => 'تیر',
            5 => 'مرداد',
            6 => 'شهریور',
            7 => 'مهر',
            8 => 'آبان',
            9 => 'آذر',
            10 => 'دی',
            11 => 'بهمن',
            12 => 'اسفند',
        ];
    }

    public function years(int $before = 5, int $after = 5): array
    {
        $current = Jalalian::now()->getYear();

        return range($current - $before, $current + $after);
    }

    public function daysInMonth(int $year, int $month): int
    {
        return Jalalian::fromFormat('Y/n/j', "{$year}/{$month}/1")->getMonthDays();
    }

    public function parse(string $jalali): Carbon
    {
        $parts = array_map('intval', explode('/', str_replace('-', '/', $jalali)));

        return Jalalian::fromFormat('Y/n/j', "{$parts[0]}/{$parts[1]}/{$parts[2]}")->toCarbon()->startOfDay();
    }
}
