<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAddressRequest extends FormRequest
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
            'title'=>'nullable',
            'building_no'=>'nullable',
            'street_no' => 'nullable',
            'area'=>'nullable',
            'latitude'=>'nullable',
            'longitude'=>'nullable',
            'complete_address'=>'nullable',
            'floor' => 'nullable',
            'post_code'=>'nullable',
            'city'=>'nullable',
            'add_note' => 'nullable',
        ];
    }
}
