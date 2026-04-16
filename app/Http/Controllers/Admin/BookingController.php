<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

// Controller ini dipakai admin untuk meninjau dan mengubah status booking.
class BookingController extends Controller
{
    public function index(): View
    {
        return view('admin.bookings.index', [
            'bookings' => Booking::query()
                ->with(['user', 'flight.airline'])
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'flight.airline']);

        return view('admin.bookings.show', [
            'booking' => $booking,
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): RedirectResponse
    {
        $status = $request->validated('status');

        if ($status === Booking::STATUS_APPROVED && blank($booking->payment_proof)) {
            return back()->with('error', 'Booking tidak bisa di-approve sebelum user mengunggah bukti pembayaran.');
        }

        $booking->update([
            'status' => $status,
            'payment_status' => match ($status) {
                Booking::STATUS_APPROVED => Booking::PAYMENT_PAID,
                Booking::STATUS_REJECTED => Booking::PAYMENT_REJECTED,
                default => Booking::PAYMENT_PENDING,
            },
            'paid_at' => Carbon::now(),
            'admin_note' => $request->validated('admin_note'),
        ]);

        $booking->flight->refresh();
        $booking->flight->syncAvailabilityStatus();

        return back()->with(
            'status',
            $booking->status === Booking::STATUS_APPROVED ? 'Booking berhasil disetujui.' : 'Booking berhasil ditolak.'
        );
    }
}
