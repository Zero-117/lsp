<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFlightRequest;
use App\Http\Requests\Admin\UpdateFlightRequest;
use App\Models\Airline;
use App\Models\Flight;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

// Controller ini dipakai admin untuk CRUD data penerbangan.
class FlightController extends Controller
{
    public function index(): View
    {
        return view('admin.flights.index', [
            // Ambil daftar penerbangan untuk ditampilkan di tabel admin.
            'flights' => Flight::query()
                ->with('airline')
                ->orderBy('departure_date')
                ->orderBy('departure_time')
                ->paginate(10)
                ->withQueryString(),
            // Daftar maskapai dipakai sebagai pilihan di form tambah/edit.
            'airlines' => Airline::query()->orderBy('name')->get(),
            // Null artinya form sedang mode tambah, bukan edit.
            'editableFlight' => null,
            // Daftar status dipakai untuk isi dropdown status penerbangan.
            'statuses' => Flight::statuses(),
        ]);
    }

    public function store(StoreFlightRequest $request): RedirectResponse
    {
        // Simpan data penerbangan baru dari form admin.
        $flight = Flight::query()->create($request->validated());
        // Setelah disimpan, status disesuaikan lagi dengan jumlah kursi yang tersedia.
        $flight->syncAvailabilityStatus();

        return redirect()->route('admin.flights.index')->with('status', 'Penerbangan berhasil ditambahkan.');
    }

    public function edit(Flight $flight): View
    {
        return view('admin.flights.index', [
            // Tabel tetap ditampilkan saat mode edit supaya admin tetap melihat daftar data.
            'flights' => Flight::query()
                ->with('airline')
                ->orderBy('departure_date')
                ->orderBy('departure_time')
                ->paginate(10)
                ->withQueryString(),
            'airlines' => Airline::query()->orderBy('name')->get(),
            // Isi ini dikirim agar modal tahu data flight mana yang sedang diedit.
            'editableFlight' => $flight,
            'statuses' => Flight::statuses(),
        ]);
    }

    public function update(UpdateFlightRequest $request, Flight $flight): RedirectResponse
    {
        // Perbarui data penerbangan dengan input terbaru dari admin.
        $flight->update($request->validated());
        // Refresh dipakai agar object flight membaca data terbaru dari database.
        $flight->refresh();
        $flight->syncAvailabilityStatus();

        return redirect()->route('admin.flights.edit', $flight)->with('status', 'Penerbangan berhasil diperbarui.');
    }

    public function destroy(Flight $flight): RedirectResponse
    {
        // Hapus jadwal penerbangan yang dipilih admin.
        $flight->delete();

        return redirect()->route('admin.flights.index')->with('status', 'Penerbangan berhasil dihapus.');
    }
}
