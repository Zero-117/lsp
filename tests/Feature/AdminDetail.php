<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDetail extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_booking_detail_page(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $booking = $this->createBooking();

        $response = $this->actingAs($admin)->get(route('admin.bookings.show', $booking));

        $response->assertOk();
        $response->assertSee('Detail Booking');
        $response->assertSee($booking->booking_code);
        $response->assertSee($booking->passenger_name);
    }

    public function test_regular_user_cannot_open_admin_booking_detail_page(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_USER,
        ]);

        $booking = $this->createBooking();

        $response = $this->actingAs($user)->get(route('admin.bookings.show', $booking));

        $response->assertForbidden();
    }

    public function test_admin_can_update_status_from_booking_detail_page(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $booking = $this->createBooking([
            'payment_status' => Booking::PAYMENT_PAID,
            'payment_proof' => 'payment-proofs/sample.png',
        ]);

        $response = $this
            ->actingAs($admin)
            ->from(route('admin.bookings.show', $booking))
            ->patch(route('admin.bookings.status', $booking), [
                'status' => Booking::STATUS_APPROVED,
                'admin_note' => 'Bukti valid dan nominal sesuai.',
            ]);

        $response->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();

        $this->assertSame(Booking::STATUS_APPROVED, $booking->status);
        $this->assertSame(Booking::PAYMENT_PAID, $booking->payment_status);
        $this->assertSame('Bukti valid dan nominal sesuai.', $booking->admin_note);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createBooking(array $attributes = []): Booking
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_USER,
        ]);

        $airline = Airline::query()->create([
            'name' => 'Smart Air',
            'code' => 'SA',
            'country' => 'Indonesia',
            'email' => 'ops@smartair.test',
            'status' => Airline::STATUS_ACTIVE,
        ]);

        $flight = Flight::query()->create([
            'airline_id' => $airline->id,
            'flight_number' => 'SA-101',
            'origin' => 'Jakarta',
            'destination' => 'Bali',
            'departure_date' => '2026-05-01',
            'departure_time' => '08:00:00',
            'arrival_date' => '2026-05-01',
            'arrival_time' => '10:00:00',
            'available_seats' => 24,
            'price' => 1250000,
            'status' => Flight::STATUS_AVAILABLE,
        ]);

        return Booking::query()->create(array_merge([
            'user_id' => $customer->id,
            'flight_id' => $flight->id,
            'booking_code' => 'BK-20260501-001',
            'passenger_name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'class' => Flight::CLASS_ECONOMY,
            'seat_number' => '12A',
            'total_price' => 1250000,
            'payment_method' => Booking::METHOD_BANK_TRANSFER,
            'payment_channel' => 'bca',
            'payment_destination_name' => 'PT Smart Flight Nusantara',
            'payment_destination_number' => '0145588990',
            'payment_status' => Booking::PAYMENT_PENDING,
            'status' => Booking::STATUS_PENDING,
        ], $attributes));
    }
}
