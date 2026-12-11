<?php

namespace Database\Seeders;

use App\Models\Gym;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Platform admin (approves gyms)
        if (! User::where('email', 'admin@example.com')->exists()) {
            User::forceCreate([
                'name' => 'Platform Admin',
                'email' => 'admin@example.com',
                'password' => 'password',
                'role' => User::SUPER_ADMIN,
            ]);
        }

        // Demo gym owner with an approved gym and two courts
        if (! User::where('email', 'owner@example.com')->exists()) {
            $owner = User::forceCreate([
                'name' => 'Barangay Owner',
                'email' => 'owner@example.com',
                'password' => 'password',
                'role' => User::OWNER,
            ]);

            $gym = $owner->gym()->create([
                'name' => 'Barangay Sample Covered Court',
                'address' => 'Barangay Sample, Cebu City',
                'contact_number' => '0912 345 6789',
                'gcash_number' => '0917 123 4567',
                'gcash_name' => 'Barangay Owner',
                'description' => 'Covered court with night lighting, open to the community.',
                'opening_time' => '06:00',
                'closing_time' => '22:00',
                'status' => Gym::APPROVED,
            ]);

            $gym->courts()->create(['name' => 'Court A', 'location' => 'Main covered court', 'description' => 'Full-size court with lights.', 'hourly_rate' => 350]);
            $gym->courts()->create(['name' => 'Court B', 'location' => 'Beside the barangay hall', 'description' => 'Half court good for 3x3 and practice.', 'hourly_rate' => 200]);
        }

        // Demo client
        if (! User::where('email', 'user@example.com')->exists()) {
            User::create([
                'name' => 'Sample Client',
                'email' => 'user@example.com',
                'password' => 'password',
            ]);
        }
    }
}
