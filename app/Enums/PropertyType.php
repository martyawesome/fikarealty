<?php

namespace App\Enums;

enum PropertyType: string
{
    case ResidentialLot = 'Residential Lot';
    case CommercialLot = 'Commercial Lot';
    case HouseAndLot = 'House and Lot';
    case Townhouse = 'Townhouse';
    case Condo = 'Condo Unit';
    case FarmLot = 'Farm Lot';
    case Warehouse = 'Warehouse';
    case AptBldg = 'Apartment Building';
    case CommercialSpace = "Commercial Space";
    case CommercialBldg = 'Commercial Building';

    // Helper method to get all values easily for dropdowns/select inputs
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

}