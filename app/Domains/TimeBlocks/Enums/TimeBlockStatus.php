<?php

namespace App\Domains\TimeBlocks\Enums;

enum TimeBlockStatus: string
{
    case Scheduled = 'scheduled';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Missed = 'missed';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'برنامه‌ریزی‌شده',
            self::InProgress => 'در حال انجام',
            self::Completed => 'انجام‌شده',
            self::Missed => 'از دست رفته',
            self::Skipped => 'رد شده',
        };
    }
}
