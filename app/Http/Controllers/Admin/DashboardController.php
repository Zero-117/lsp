<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Contracts\View\View;

// Controller ini menyiapkan ringkasan data untuk dashboard admin.
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'stats' => [
                'users' => User::query()->count(),
                'airlines' => Airline::query()->where('status', Airline::STATUS_ACTIVE)->count(),
                'flights' => Flight::query()->where('status', Flight::STATUS_AVAILABLE)->count(),
                'pendingBookings' => Booking::query()->where('status', Booking::STATUS_PENDING)->count(),
            ],
            'recentBookings' => Booking::query()
                ->with(['user', 'flight.airline'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
