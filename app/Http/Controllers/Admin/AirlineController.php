<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAirlineRequest;
use App\Http\Requests\Admin\UpdateAirlineRequest;
use App\Models\Airline;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

// Controller ini dipakai admin untuk CRUD data maskapai.
class AirlineController extends Controller
{
    public function index(): View
    {
        return view('admin.airlines.index', [
            'airlines' => Airline::query()->withCount('flights')->latest()->paginate(10)->withQueryString(),
            'editableAirline' => null,
            'statuses' => Airline::statuses(),
        ]);
    }

    public function store(StoreAirlineRequest $request): RedirectResponse
    {
        Airline::query()->create($request->validated());

        return redirect()->route('admin.airlines.index')->with('status', 'Maskapai berhasil ditambahkan.');
    }

    public function edit(Airline $airline): View
    {
        return view('admin.airlines.index', [
            'airlines' => Airline::query()->withCount('flights')->latest()->paginate(10)->withQueryString(),
            'editableAirline' => $airline,
            'statuses' => Airline::statuses(),
        ]);
    }

    public function update(UpdateAirlineRequest $request, Airline $airline): RedirectResponse
    {
        $airline->update($request->validated());

        return redirect()->route('admin.airlines.edit', $airline)->with('status', 'Maskapai berhasil diperbarui.');
    }

    public function destroy(Airline $airline): RedirectResponse
    {
        $airline->delete();

        return redirect()->route('admin.airlines.index')->with('status', 'Maskapai berhasil dihapus.');
    }
}
