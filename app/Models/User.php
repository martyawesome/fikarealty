<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Enums\UserStatus;
use App\Enums\UserType;
// 1. Import Spatie's HasRoles trait
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use HasRoles;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'nickname',
        'email',
        'phone_number',
        'password',
        'viber_number',
        'whatsapp_number',
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'website_url',
        'profile_photo',
        'password',
        'user_status'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'user_type' => UserType::class, // Automatically casts to your Enum
        'user_status' => UserStatus::class, // Automatically casts to your Enum
    ];

    public function getRoleNameAttribute(): string
    {
        return ucfirst(auth()->user()?->getRoleNames()->first() ?? 'No Role');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserType::Admin->value);
    }

    public function isAgent(): bool
    {
        return $this->hasRole(UserType::Agent->value);
    }

    /**
     * Safely handle saving user_types whether they come in as Enums or strings.
     */
    protected function userTypes(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $decoded = json_decode($value, true) ?? [];
                // Map database strings back into Enum instances (optional, but great if you want Enums in code)
                return collect($decoded)->map(fn($item) => UserType::tryFrom($item) ?? $item)->toArray();
            },
            set: function ($value) {
                // Ensure we safely map items to strings before saving to JSON
                $serialized = collect($value)->map(function ($item) {
                    return $item instanceof UserType ? $item->value : $item;
                })->toArray();

                return json_encode($serialized);
            }
        );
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

    public function assignedListings(): BelongsToMany
    {
        return $this->belongsToMany(Listing::class, 'agent_listing', 'user_id', 'listing_id')
            ->withTimestamps(); // remove if agent_listing has no created_at/updated_at
    }

    public function getAssignedListings(): LengthAwarePaginator
    {
        return $this->assignedListings()->paginate(10);
    }

}
