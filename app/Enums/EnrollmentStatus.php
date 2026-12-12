<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case REGISTERED = 'registered';
    case ACTIVE = 'active';
    case DROPPED = 'dropped';
    case WITHDRAWN = 'withdrawn';
    case COMPLETED = 'completed';
    case FAILED = 'failed';

    public static function values(): array
    {
        return array_map(static fn (self $status) => $status->value, self::cases());
    }
}
