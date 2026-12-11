<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['required_without:customer_id', 'nullable', 'string', 'max:255'],
            'customer_email' => [
                'required_without:customer_id',
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($this->integer('customer_id')),
            ],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'facility_id' => [
                'required',
                'integer',
                Rule::exists('facilities', 'id')->where('status', 'active'),
            ],
            'booking_channel' => ['sometimes', 'string', Rule::in(['web', 'mobile', 'admin'])],
            'start_at' => ['required', 'date', 'after_or_equal:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
