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
