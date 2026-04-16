<?php

namespace App\Http\Requests\Admin;

use App\Models\Flight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

// Request ini memvalidasi form edit penerbangan dari admin.
class UpdateFlightRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Flight $flight */
        $flight = $this->route('flight');
        $minimumSeats = max(1, $flight->activeBookingsCount());

        return [
            'airline_id' => ['required', 'exists:airlines,id'],
            'flight_number' => ['required', 'string', 'max:50', Rule::unique('flights', 'flight_number')->ignore($flight->id)],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255', 'different:origin'],
            'departure_date' => ['required', 'date'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_date' => ['required', 'date', 'after_or_equal:departure_date'],
            'arrival_time' => ['required', 'date_format:H:i'],
            'available_seats' => ['required', 'integer', "min:{$minimumSeats}"],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(Flight::statuses())],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator): void {
                $departureDate = $this->input('departure_date');
                $departureTime = $this->input('departure_time');
                $arrivalDate = $this->input('arrival_date');
                $arrivalTime = $this->input('arrival_time');

                if (! $departureDate || ! $departureTime || ! $arrivalDate || ! $arrivalTime) {
                    return;
                }

                $departureAt = Carbon::parse("{$departureDate} {$departureTime}");
                $arrivalAt = Carbon::parse("{$arrivalDate} {$arrivalTime}");

                if ($arrivalAt->lessThanOrEqualTo($departureAt)) {
                    $validator->errors()->add('arrival_time', 'Waktu tiba harus setelah waktu keberangkatan.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        /** @var Flight $flight */
        $flight = $this->route('flight');
        $minimumSeats = max(1, $flight->activeBookingsCount());

        return [
            'available_seats.min' => "Total kursi tidak boleh kurang dari {$minimumSeats} karena sudah ada booking aktif.",
        ];
    }
}
