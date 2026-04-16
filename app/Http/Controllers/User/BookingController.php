<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreBookingRequest;
use App\Http\Requests\User\UploadPaymentProofRequest;
use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

// Controller ini menangani proses booking yang dilakukan user.
class BookingController extends Controller
{
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        // Cari flight yang dipilih user dan pastikan statusnya masih bisa dipesan.
        $flight = Flight::query()
            ->with('airline')
            ->whereKey($request->integer('flight_id'))
            ->where('status', Flight::STATUS_AVAILABLE)
            ->firstOrFail();

        // Class dipilih saat booking, bukan lagi saat admin membuat flight.
        $travelClass = $request->string('class')->toString();
        $paymentMethod = $request->string('payment_method')->toString();
        $paymentChannel = $request->string('payment_channel')->toString();
        $paymentOption = Booking::paymentOption($paymentMethod, $paymentChannel);

        // Pengaman tambahan supaya user tidak bisa booking jika kursi sudah habis.
        if ($flight->seatsRemaining() < 1) {
            throw ValidationException::withMessages([
                'flight_id' => 'Kursi untuk penerbangan ini sudah habis.',
            ]);
        }

        if (! $paymentOption) {
            throw ValidationException::withMessages([
                'payment_channel' => 'Metode pembayaran yang dipilih tidak tersedia.',
            ]);
        }

        // Membuat kode booking unik harian, misalnya BK-20260413-001.
        $sequence = Booking::query()->whereDate('created_at', today())->count() + 1;
        $bookingCode = 'BK-'.Carbon::now()->format('Ymd').'-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);

        // Simpan booking baru milik user.
        $booking = Booking::query()->create([
            'user_id' => $request->user()->id,
            'flight_id' => $flight->id,
            'booking_code' => $bookingCode,
            'passenger_name' => $request->string('passenger_name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->string('phone')->toString(),
            'class' => $travelClass,
            'seat_number' => strtoupper($request->string('seat_number')->toString()),
            'total_price' => $flight->classPrice($travelClass),
            'payment_method' => $paymentMethod,
            'payment_channel' => $paymentChannel,
            'payment_destination_name' => $paymentOption['account_name'],
            'payment_destination_number' => $paymentOption['account_number'],
            'payment_status' => Booking::PAYMENT_PENDING,
            'status' => Booking::STATUS_PENDING,
        ]);

        // Setelah ada booking baru, sisa kursi dan status flight ikut disegarkan.
        $flight->refresh();
        $flight->syncAvailabilityStatus();

        return redirect()->route('user.bookings.show', $booking)->with('status', 'Booking berhasil dibuat dan menunggu review admin.');
    }

    public function uploadProof(UploadPaymentProofRequest $request, Booking $booking): RedirectResponse
    {
        // User hanya boleh upload bukti ke booking miliknya sendiri.
        abort_unless($booking->user_id === auth()->id(), 403);

        if ($booking->status !== Booking::STATUS_PENDING) {
            return redirect()->route('user.bookings.show', $booking)->with('error', 'Bukti pembayaran hanya bisa diunggah saat booking masih pending.');
        }

        if ($booking->payment_proof) {
            return redirect()->route('user.bookings.show', $booking)->with('error', 'Bukti pembayaran sudah pernah diunggah dan tidak bisa diganti lagi.');
        }

        // File gambar disimpan di storage publik agar bisa dilihat ulang oleh user dan admin.
        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $booking->update([
            'payment_proof' => $path,
            'payment_status' => Booking::PAYMENT_PENDING,
        ]);

        return redirect()->route('user.bookings.show', $booking)->with('status', 'Bukti pembayaran berhasil diunggah dan menunggu konfirmasi admin.');
    }

    public function show(Booking $booking): View
    {
        // User hanya boleh melihat detail booking miliknya sendiri.
        abort_unless($booking->user_id === auth()->id(), 403);

        // Load relasi supaya data maskapai dan flight siap ditampilkan di halaman detail.
        $booking->load(['flight.airline']);

        return view('user.bookings.show', [
            'booking' => $booking,
        ]);
    }
}
