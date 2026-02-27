<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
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
            'pickup_address' => 'required|string|max:255',
            'pickup_lat' => 'required|string|max:100',
            'pickup_long' => 'required|string|max:100',
            'pickup_contact_phone' => 'required|string|max:20',
            'pickup_notes' => 'nullable|string|max:500',
            'delivery_address' => 'required|string|max:255',
            'delivery_lat' => 'required|string|max:100',
            'delivery_long' => 'required|string|max:100',
            'delivery_contact_phone' => 'required|string|max:20',
            'delivery_notes' => 'nullable|string|max:500',
            'total' => 'required|numeric|min:0',
            // 'sub_total' => 'required|numeric|min:0',
            // 'qty' => 'required|integer|min:1',
            // 'weight' => 'required|numeric|min:0',
            // 'category' => 'required|string|max:100',
            'vehicle_id' => 'required|exists:vehicles,id',
            
        ];
    }
}
