<?php

namespace App\Http\Requests\Admin;

use App\Models\Airline;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Request ini memvalidasi form edit maskapai dari admin.
class UpdateAirlineRequest extends FormRequest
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
        /** @var Airline $airline */
        $airline = $this->route('airline');

        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:10', Rule::unique('airlines', 'code')->ignore($airline->id)],
            'country' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('airlines', 'email')->ignore($airline->id)],
            'status' => ['required', Rule::in(Airline::statuses())],
        ];
    }
}
