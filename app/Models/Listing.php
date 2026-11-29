<?php

namespace App\Models;

use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Enums\ListingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Listing extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'listings';

    protected $guarded = [];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'price',
        'property_type',
        'listing_type',
        'listing_status',
        'property_status',
        'bedrooms',
        'bathrooms',
        'parking',
        'floor_area',
        'lot_area',
        'location',
        'barangay',
        'city',
        'province',
        'subd_village',
        'latitude',
        'longitude',
        'virtual_tour_url',
        'user_id',
        'is_featured',
        'monthly_rent',
        'security_deposit',
        'monthly_advance',
        'min_lease_term_months'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'floor_area' => 'decimal:2',
        'lot_area' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'parking' => 'integer',
        'is_featured' => 'boolean',
        'monthly_rent' => 'decimal:2',
        'security_deposit' => 'integer',
        'monthly_advance' => 'integer',
        'min_lease_term_months' => 'integer',
        'property_status' => PropertyStatus::class, // Automatically casts to your Enum
        'property_type' => PropertyType::class, // Automatically casts to your Enum
        'listing_status' => ListingStatus::class,
        'listing_type' => ListingType::class, // Automatically casts to your Enum
    ];

    /**
     * Relationship: A listing belongs to a user (agent/broker).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Determine if the listing is currently pending.
     */
    public function isPending(): bool
    {
        return $this->listing_status === ListingStatus::Pending;
    }

    /**
     * Determine if the listing is currently pending.
     */
    public function isForSale(): bool
    {
        return $this->listing_type === ListingType::ForSale;
    }

    // Optional: Automatically generate a 300x300 thumbnail on upload
    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->nonQueued(); // Generates immediately without needing a queue worker
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')
            ->singleFile(); // Automatically deletes the previous cover photo on new upload
    }

    /**
     * Calculate a flexible reservation, down payment, and monthly amortization breakdown.
     * 
     * @param float $downpaymentPercent Percentage of price for down payment (e.g., 0.20 for 20%)
     * @param float $reservationFee Flat reservation fee to deduct from the down payment
     * @param int $downpaymentMonths Months to pay the remaining down payment (e.g., 12, 24 months)
     * @param int $loanYears Remaining loan term in years (e.g., 15, 20 years)
     * @param float $annualInterestRate Annual interest rate for the remaining balance (e.g., 0.07 for 7%)
     * @return array
     */
    public function getPaymentBreakdown(
        float $downpaymentPercent = 0.20,
        float $reservationFee = 10000.00,
        int $downpaymentMonths = 12,
        int $loanYears = 20,
        float $annualInterestRate = 0.07
    ): array {
        $totalPrice = $this->price ?? 0;

        // 1. Down Payment Calculations
        $totalDownpayment = $totalPrice * $downpaymentPercent;
        // Reservation fee is typically deducted from the total down payment due
        $netDownpayment = max($totalDownpayment - $reservationFee, 0);

        $monthlyDownpayment = ($downpaymentMonths > 0) ? ($netDownpayment / $downpaymentMonths) : 0;

        // 2. Remaining Loan Balance (Financed Amount)
        $loanAmount = max($totalPrice - $totalDownpayment, 0);

        // 3. Monthly Amortization (Mortgage) Calculation
        $monthlyInterestRate = $annualInterestRate / 12;
        $totalLoanMonths = $loanYears * 12;
        $monthlyAmortization = 0;

        if ($loanAmount > 0 && $totalLoanMonths > 0) {
            if ($monthlyInterestRate > 0) {
                $monthlyAmortization = ($loanAmount * $monthlyInterestRate * pow(1 + $monthlyInterestRate, $totalLoanMonths))
                    / (pow(1 + $monthlyInterestRate, $totalLoanMonths) - 1);
            } else {
                $monthlyAmortization = $loanAmount / $totalLoanMonths;
            }
        }

        return [
            'total_price' => round($totalPrice, 2),
            'reservation_fee' => round($reservationFee, 2),
            'downpayment_percentage' => $downpaymentPercent * 100,
            'total_downpayment' => round($totalDownpayment, 2),
            'net_downpayment' => round($netDownpayment, 2),
            'downpayment_months' => $downpaymentMonths,
            'monthly_downpayment' => round($monthlyDownpayment, 2),
            'loan_amount' => round($loanAmount, 2),
            'loan_years' => $loanYears,
            'monthly_amortization' => round($monthlyAmortization, 2),
        ];
    }
    /**
     * The agents assigned to this listing.
     */
    public function agents(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'agent_listing', 'listing_id', 'user_id')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

}