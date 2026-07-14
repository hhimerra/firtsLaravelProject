<?php

namespace App\Http\Requests\Request;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_id' => ['sometimes', 'integer', 'exists:company_users,id'],
            'address_id' => ['sometimes', 'integer', 'exists:company_addresses,id'],
            'entrance' => ['sometimes', 'integer', 'min:1'],
            'date' => ['sometimes', 'date', 'date_format:Y-m-d'],
            'time' => ['sometimes', 'date_format:H:i'],
            'employee_name' => ['sometimes', 'string', 'min:3', 'max:255'],
            'work_type' => ['sometimes', 'string', 'min:3', 'max:255'],
            'is_emergency' => ['boolean'],
            'apartment' => ['sometimes', 'string', 'max:255'],
            'project_number' => ['sometimes', 'string', 'min:3', 'max:255'],
            'comment' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', 'in:new,completed,cancelled'],
        ];
    }
}
