<?php

namespace Database\Seeders;

use App\Models\Airline;
use Illuminate\Database\Seeder;

// Seeder ini mengisi beberapa maskapai awal agar admin tidak mulai dari data kosong.
class AirlineSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $airlines = [
            ['name' => 'Garuda Indonesia', 'code' => 'GA', 'country' => 'Indonesia', 'email' => 'admin@garuda.test', 'status' => Airline::STATUS_ACTIVE],
            ['name' => 'Citilink', 'code' => 'QG', 'country' => 'Indonesia', 'email' => 'admin@citilink.test', 'status' => Airline::STATUS_ACTIVE],
            ['name' => 'Batik Air', 'code' => 'ID', 'country' => 'Indonesia', 'email' => 'admin@batikair.test', 'status' => Airline::STATUS_ACTIVE],
            ['name' => 'Lion Air', 'code' => 'JT', 'country' => 'Indonesia', 'email' => 'admin@lionair.test', 'status' => Airline::STATUS_ACTIVE],
            ['name' => 'AirAsia', 'code' => 'QZ', 'country' => 'Malaysia', 'email' => 'admin@airasia.test', 'status' => Airline::STATUS_INACTIVE],
        ];

        foreach ($airlines as $airline) {
            Airline::query()->updateOrCreate(
                ['code' => $airline['code']],
                $airline,
            );
        }
    }
}
