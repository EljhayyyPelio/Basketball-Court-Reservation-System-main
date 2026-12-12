<?php

namespace Database\Seeders;

use App\Models\Gym;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Platform admin (approves covered courts)
        if (! User::where('email', 'admin@example.com')->exists()) {
            User::forceCreate([
                'name' => 'Platform Admin',
                'email' => 'admin@example.com',
                'password' => 'password',
                'role' => User::SUPER_ADMIN,
            ]);
        }

        // Sample listings. Names, addresses and map pins of the first three are real places in
        // Tacloban City (from Google Maps). Owners, rates and descriptions are made-up TEST data.
        $samples = [
            [
                'email' => 'owner109a@example.com',
                'owner' => 'Sample Owner 1',
                'gym' => [
                    'name' => 'Brgy. 109-A Multipurpose Building',
                    'address' => '118 Calanipawan Rd',
                    'barangay' => 'Barangay 109-A',
                    'latitude' => 11.2050993,
                    'longitude' => 124.9994990,
                ],
                'courts' => [
                    ['name' => 'Main Court', 'location' => 'Multipurpose building', 'hourly_rate' => 300],
                ],
            ],
            [
                'email' => 'owner109@example.com',
                'owner' => 'Sample Owner 2',
                'gym' => [
                    'name' => 'Phase 6 Basketball Court',
                    'address' => 'V&G Subdivision',
                    'barangay' => 'Barangay 109 (V & G Subd.)',
                    'latitude' => 11.1972761,
                    'longitude' => 124.9960319,
                ],
                'courts' => [
                    ['name' => 'Main Court', 'location' => 'Phase 6', 'hourly_rate' => 250],
                ],
            ],
            [
                'email' => 'owner92@example.com',
                'owner' => 'Sample Owner 3',
                'gym' => [
                    'name' => 'Barangay 92 Basketball Court',
                    'address' => 'Apitong',
                    'barangay' => 'Barangay 92 (Apitong)',
                    'latitude' => 11.2178881,
                    'longitude' => 124.9912626,
                ],
                'courts' => [
                    ['name' => 'Main Court', 'location' => 'Barangay 92', 'hourly_rate' => 350],
                ],
            ],
            [
                // Fictional listing that also accepts GCash, to demo the payment feature.
                'email' => 'owner@example.com',
                'owner' => 'Sample Owner 4',
                'gym' => [
                    'name' => 'Demo Covered Court',
                    'address' => 'Sample Street',
                    'barangay' => 'Barangay 88',
                    'contact_number' => '0912 345 6789',
                    'gcash_number' => '0917 123 4567',
                    'gcash_name' => 'Sample Owner 4',
                ],
                'courts' => [
                    ['name' => 'Court A', 'location' => 'Main covered court', 'hourly_rate' => 400],
                    ['name' => 'Court B', 'location' => 'Beside the hall', 'hourly_rate' => 200],
                ],
            ],
        ];

        foreach ($samples as $sample) {
            if (User::where('email', $sample['email'])->exists()) {
                continue; // already seeded
            }

            $owner = User::forceCreate([
                'name' => $sample['owner'],
                'email' => $sample['email'],
                'password' => 'password',
                'role' => User::OWNER,
            ]);

            $gym = $owner->gym()->create($sample['gym'] + [
                'description' => 'Sample listing for testing. Rates and contact details are not official.',
                'opening_time' => '06:00',
                'closing_time' => '22:00',
                'status' => Gym::APPROVED,
            ]);

            foreach ($sample['courts'] as $court) {
                $gym->courts()->create($court + ['description' => 'Sample court for testing.']);
            }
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
