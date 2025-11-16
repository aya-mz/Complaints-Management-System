<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class UpdateGovernmentRequest extends FormRequest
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
        $id = $this->route('id');
        return [
            'name' => ['nullable', "unique:governments,name,$id,id"],
            'contact_email' => ['nullable', 'email', "unique:governments,contact_email,$id,id"],
            'description' => ['nullable'],
            'governorate' => ['nullable'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
