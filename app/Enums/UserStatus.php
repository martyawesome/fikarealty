<?php

namespace App\Enums;

enum UserStatus: string
{
    case ACTIVE = 'Active';
    case PENDING = 'Pending';
    case INACTIVE = 'Inactive';
    case SUSPENDED = 'Suspended';

    // Helper method to get all values easily for dropdowns/select inputs
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}