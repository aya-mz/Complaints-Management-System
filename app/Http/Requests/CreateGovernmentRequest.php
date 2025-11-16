<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class CreateGovernmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'unique:governments,name'],
            'contact_email' => ['required', 'email', 'unique:governments,contact_email'],
            'description' => ['required'],
            'governorate' => ['required'],
            'is_active' => ['boolean'],
        ];
    }
}
