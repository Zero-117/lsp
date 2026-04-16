<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Contracts\View\View;

// Controller ini menyiapkan halaman dashboard milik user yang sudah login.
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        return view('user.dashboard.index', [
            'flights' => Flight::query()
                ->with('airline')
                ->where('status', Flight::STATUS_AVAILABLE)
                ->orderBy('departure_date')
                ->orderBy('departure_time')
                ->get(),
            'bookings' => Booking::query()
                ->with('flight.airline')
                ->whereBelongsTo($user)
                ->latest()
                ->get(),
            'upcomingBooking' => Booking::query()
                ->with('flight.airline')
                ->whereBelongsTo($user)
                ->latest()
                ->first(),
            'classes' => Flight::classes(),
            'paymentMethods' => Booking::paymentMethods(),
            'paymentOptions' => Booking::paymentOptions(),
        ]);
    }
}
