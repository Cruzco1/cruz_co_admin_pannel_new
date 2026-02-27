<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'          => 'required|exists:restaurants,id',
            'name'        => 'required|string|max:191',
            'logo'        => 'nullable|image|mimes:jpeg,png,jpg',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg',
            'address'     => 'required|string|max:191',
            'latitude'    => 'required',
            'longitude'   => 'required',
            'description' => 'required|string|max:191',
        ];
    }
}
