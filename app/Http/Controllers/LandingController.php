<?php

namespace App\Http\Controllers;

use App\Models\Airline;
use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

// Controller ini menyiapkan data untuk halaman landing publik.
class LandingController extends Controller
{
    public function __invoke(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'user.dashboard');
        }

        return view('landing.index', [
            'featuredFlights' => Flight::query()
                ->with('airline')
                ->where('status', Flight::STATUS_AVAILABLE)
                ->orderBy('departure_date')
                ->orderBy('departure_time')
                ->limit(6)
                ->get(),
            'stats' => [
                'airlines' => Airline::query()->where('status', Airline::STATUS_ACTIVE)->count(),
                'flights' => Flight::query()->where('status', Flight::STATUS_AVAILABLE)->count(),
                'approvedBookings' => Booking::query()->where('status', Booking::STATUS_APPROVED)->count(),
            ],
        ]);
    }
}
