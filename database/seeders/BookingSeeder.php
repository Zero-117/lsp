<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Database\Seeder;

// Seeder ini membuat contoh booking supaya dashboard admin dan user langsung punya data.
class BookingSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $bookings = [
            [
                'email' => 'user@gmail.com',
                'flight_number' => 'JT-905',
                'booking_code' => 'BK-20260412-003',
                'passenger_name' => 'user',
                'phone' => '081234567803',
                'class' => 'first',
                'seat_number' => '1C',
                'payment_method' => Booking::METHOD_E_WALLET,
                'payment_channel' => 'gopay',
                'payment_status' => Booking::PAYMENT_REJECTED,
                'status' => Booking::STATUS_REJECTED,
            ],
            [
                'email' => 'user@gmail.com',
                'flight_number' => 'GA-401',
                'booking_code' => 'BK-20260415-001',
                'passenger_name' => 'User Demo',
                'phone' => '081234567801',
                'class' => 'business',
                'seat_number' => '7A',
                'payment_method' => Booking::METHOD_BANK_TRANSFER,
                'payment_channel' => 'bca',
                'payment_status' => Booking::PAYMENT_PAID,
                'status' => Booking::STATUS_APPROVED,
            ],
        ];

        foreach ($bookings as $item) {
            $user = User::query()->where('email', $item['email'])->firstOrFail();
            $flight = Flight::query()->where('flight_number', $item['flight_number'])->firstOrFail();
            $paymentOption = Booking::paymentOption($item['payment_method'], $item['payment_channel']);

            if (! $paymentOption) {
                throw new \RuntimeException("Payment option tidak ditemukan untuk booking {$item['booking_code']}.");
            }

            Booking::query()->updateOrCreate(
                ['booking_code' => $item['booking_code']],
                [
                    'user_id' => $user->id,
                    'flight_id' => $flight->id,
                    'passenger_name' => $item['passenger_name'],
                    'email' => $user->email,
                    'phone' => $item['phone'],
                    'class' => $item['class'],
                    'seat_number' => $item['seat_number'],
                    'total_price' => $flight->classPrice($item['class']),
                    'payment_method' => $item['payment_method'],
                    'payment_channel' => $item['payment_channel'],
                    'payment_destination_name' => $paymentOption['account_name'],
                    'payment_destination_number' => $paymentOption['account_number'],
                    'payment_status' => $item['payment_status'],
                    'paid_at' => $item['payment_status'] !== Booking::PAYMENT_PENDING ? now() : null,
                    'status' => $item['status'],
                ],
            );
        }
    }
}
