<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Enums\UserType;
use App\Models\Listing;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Create all roles dynamically from your Enum
        foreach (UserType::cases() as $roleEnum) {
            Role::firstOrCreate(['name' => $roleEnum->value]);
        }

        // 2. Create a default Admin user and assign the Admin role using the Enum
        $marty = User::firstOrCreate(
            [
                'first_name' => 'Julio Martin',
                'last_name' => 'Hernandez',
                'nickname' => 'Marty',
                'email' => 'martythebroker@gmail.com',
                'phone_number' => '09175450810',
                'password' => Hash::make('password123'),
                'user_status' => 'Active',
            ]
        );

        // Assign the role using your Enum value
        $marty->assignRole(UserType::Admin);
        $marty->assignRole(UserType::Agent);

        $roxan = User::firstOrCreate(
            [
                'first_name' => 'Roxan Leiko',
                'last_name' => 'Hernandez',
                'nickname' => 'Roxan',
                'email' => 'roxanrmiguel@gmail.com',
                'phone_number' => '09173064737',
                'password' => Hash::make('password123'),
                'user_status' => 'Active',
            ]
        );

        // Assign the role using your Enum value
        $roxan->assignRole(UserType::Agent);

        Listing::factory()->count(50)->create();
    }
}
