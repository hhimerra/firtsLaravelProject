<?php

namespace App\Http\Requests\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule; // 1. ОБЯЗАТЕЛЬНО импортируем Rule

class UpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $userId = $this->route('company_user');

        return [
            'login' => ['sometimes', 'string', 'max:255', Rule::unique('company_users', 'login')->ignore($userId)],
            'email' => ['sometimes', 'string', 'email', 'max:255', Rule::unique('company_users', 'email')->ignore($userId)],
            'password' => ['nullable', 'string', 'min:5'],
            'role' => ['sometimes', 'in:ROLE_USER,ROLE_ADMIN'],
        ];
    }
}
