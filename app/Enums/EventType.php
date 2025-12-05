<?php

namespace App\Enums;
enum EventType: string
{
    case Seminar = 'seminar';
    case Workshop = 'workshop';
    case Lecture = 'lecture';
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
