<?php

namespace App\Http\Requests\Admin;

use App\Models\Airline;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// Request ini memvalidasi form tambah maskapai dari admin.
class StoreAirlineRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:10', 'unique:airlines,code'],
            'country' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:airlines,email'],
            'status' => ['required', Rule::in(Airline::statuses())],
        ];
    }
}
