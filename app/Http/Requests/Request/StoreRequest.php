<?php

namespace App\Http\Requests\Request;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'company_id' => ['required', 'integer', 'exists:company_users,id'],
            'address_id' => ['required', 'integer', 'exists:company_addresses,id'],
            'entrance' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'employee_name' => ['required', 'string', 'min:3', 'max:255'],
            'work_type' => ['required', 'string', 'min:3', 'max:255'],
            'is_emergency' => ['boolean'],
            'apartment' => ['required', 'string', 'max:255'],
            'project_number' => ['required', 'string', 'min:3', 'max:255'],
            'comment' => ['nullable', 'string'],
        ];
    }
}
