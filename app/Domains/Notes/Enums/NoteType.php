<?php

namespace App\Domains\Notes\Enums;

enum NoteType: string
{
    case Quick = 'quick';
    case Permanent = 'permanent';
    case Project = 'project';

    public function label(): string
    {
        return match ($this) {
            self::Quick => 'یادداشت سریع',
            self::Permanent => 'یادداشت دائمی',
            self::Project => 'یادداشت پروژه',
        };
    }
}
