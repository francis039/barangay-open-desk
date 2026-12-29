<?php

namespace App\Enums;

enum OfficialAvailabilityStatus: string
{
    case Available = 'available';
    case CurrentlyOut = 'currently_out';
    case Unavailable = 'unavailable';
    case OnLeave = 'on_leave';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::CurrentlyOut => 'Currently Out',
            self::Unavailable => 'Unavailable',
            self::OnLeave => 'On Leave',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Available => 'text-bg-success',
            self::CurrentlyOut => 'availability-badge-out',
            self::Unavailable => 'text-bg-danger',
            self::OnLeave => 'text-bg-secondary',
        };
    }
}
