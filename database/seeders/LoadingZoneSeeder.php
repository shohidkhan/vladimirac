<?php

namespace Database\Seeders;

use App\Models\LoadingZone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LoadingZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LoadingZone::insert([
            [
                'country_id' => 12,
                'name' => 'Zone 1',
                'created_at' => now(),
            ],
            [
                'country_id' => 12,
                'name' => 'Zone 2',
                'created_at' => now(),
            ],
            [
                'country_id' => 12,
                'name' => 'Zone 3',
                'created_at' => now(),
            ],
            [
                'country_id' => 12,
                'name' => 'Zone 4',
                'created_at' => now(),
            ],
            [
                'country_id' => 12,
                'name' => 'Zone 5',
                'created_at' => now(),
            ],
            [
                'country_id' => 12,
                'name' => 'Zone 6',
                'created_at' => now(),
            ],
            [
                'country_id' => 12,
                'name' => 'Zone 7',
                'created_at' => now(),
            ]
        ]);
    }
}
