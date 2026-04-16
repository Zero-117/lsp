<?php

namespace App\Http\Requests\User;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Request ini memvalidasi isi form booking yang dikirim user.
class StoreBookingRequest extends FormRequest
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
        $paymentMethod = $this->input('payment_method');

        return [
            'flight_id' => ['required', 'exists:flights,id'],
            'passenger_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'class' => ['required', Rule::in(Flight::classes())],
            'payment_method' => ['required', Rule::in(Booking::paymentMethods())],
            'payment_channel' => ['required', Rule::in(Booking::paymentChannels($paymentMethod))],
            'seat_number' => ['required', 'string', 'max:10', 'regex:/^[0-9]{1,2}[A-Z]{1}$/'],
        ];
    }
}
