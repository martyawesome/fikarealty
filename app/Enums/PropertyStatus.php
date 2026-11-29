<?php

namespace App\Enums;

enum PropertyStatus: string
{
    case Available = 'Available';
    case Reserved = 'Reserved';
    case Sold = 'Sold';

    // Helper method to get all values easily for dropdowns/select inputs
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}