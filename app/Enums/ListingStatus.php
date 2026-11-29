<?php
namespace App\Enums;


enum ListingStatus: string
{
    case Pending = 'Pending';
    case Published = 'Published';
    case Rejected = 'Rejected';

    // You can even add helper methods for your Blade views
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Awaiting Review',
            self::Published => 'Live',
            self::Rejected => 'Needs Revision',
        };
    }

    // Helper method to get all values easily for dropdowns/select inputs
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}