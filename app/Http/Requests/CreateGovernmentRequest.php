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

    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors(),
        ], 422);

        throw new ValidationException($validator, $response);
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
