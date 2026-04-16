<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Flight;
use Illuminate\Database\Seeder;

// Seeder ini menyiapkan jadwal penerbangan contoh yang langsung terhubung ke maskapai.
class FlightSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $flights = [
            ['airline_code' => 'GA', 'flight_number' => 'GA-401', 'origin' => 'Jakarta (CGK)', 'destination' => 'Denpasar (DPS)', 'departure_date' => '2026-04-15', 'departure_time' => '07:30', 'arrival_date' => '2026-04-15', 'arrival_time' => '10:20', 'available_seats' => 120, 'price' => 1250000, 'status' => Flight::STATUS_AVAILABLE],
            ['airline_code' => 'QG', 'flight_number' => 'QG-7521', 'origin' => 'Jakarta (CGK)', 'destination' => 'Surabaya (SUB)', 'departure_date' => '2026-04-15', 'departure_time' => '09:00', 'arrival_date' => '2026-04-15', 'arrival_time' => '10:35', 'available_seats' => 80, 'price' => 850000, 'status' => Flight::STATUS_AVAILABLE],
            ['airline_code' => 'ID', 'flight_number' => 'ID-6523', 'origin' => 'Jakarta (CGK)', 'destination' => 'Medan (KNO)', 'departure_date' => '2026-04-15', 'departure_time' => '11:30', 'arrival_date' => '2026-04-15', 'arrival_time' => '13:55', 'available_seats' => 56, 'price' => 980000, 'status' => Flight::STATUS_AVAILABLE],
            ['airline_code' => 'JT', 'flight_number' => 'JT-905', 'origin' => 'Jakarta (CGK)', 'destination' => 'Makassar (UPG)', 'departure_date' => '2026-04-16', 'departure_time' => '14:00', 'arrival_date' => '2026-04-16', 'arrival_time' => '17:20', 'available_seats' => 96, 'price' => 1100000, 'status' => Flight::STATUS_AVAILABLE],
            ['airline_code' => 'QZ', 'flight_number' => 'QZ-258', 'origin' => 'Jakarta (CGK)', 'destination' => 'Singapura (SIN)', 'departure_date' => '2026-04-17', 'departure_time' => '16:30', 'arrival_date' => '2026-04-17', 'arrival_time' => '19:10', 'available_seats' => 75, 'price' => 845000, 'status' => Flight::STATUS_AVAILABLE],
            ['airline_code' => 'GA', 'flight_number' => 'GA-512', 'origin' => 'Yogyakarta (YIA)', 'destination' => 'Balikpapan (BPN)', 'departure_date' => '2026-04-18', 'departure_time' => '08:45', 'arrival_date' => '2026-04-18', 'arrival_time' => '11:10', 'available_seats' => 32, 'price' => 1375000, 'status' => Flight::STATUS_INACTIVE],
        ];

        foreach ($flights as $flight) {
            $airline = Airline::query()->where('code', $flight['airline_code'])->firstOrFail();

            Flight::query()->updateOrCreate(
                ['flight_number' => $flight['flight_number']],
                [
                    'airline_id' => $airline->id,
                    'origin' => $flight['origin'],
                    'destination' => $flight['destination'],
                    'departure_date' => $flight['departure_date'],
                    'departure_time' => $flight['departure_time'],
                    'arrival_date' => $flight['arrival_date'],
                    'arrival_time' => $flight['arrival_time'],
                    'available_seats' => $flight['available_seats'],
                    'price' => $flight['price'],
                    'status' => $flight['status'],
                ],
            );
        }
    }
}
