<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Foundation\Http\FormRequest;

class OrderCostRequest extends FormRequest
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
            'pickup_lat' => 'required|string|max:100',
            'pickup_long' => 'required|string|max:100',
            'delivery_lat' => 'required|string|max:100',
            'delivery_long' => 'required|string|max:100',
            'weight' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:100',
            'vehicle_id'=> 'required',
        ];
    }
}
