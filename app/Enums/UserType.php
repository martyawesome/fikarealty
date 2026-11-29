<?php

namespace App\Enums;

enum UserType: string
{
    case Admin = 'Admin';
    case Agent = 'Agent';
    case Client = 'Client';

    // Helper method to get all values easily for dropdowns/select inputs
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}