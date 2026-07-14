<?php

namespace App\Http\Requests\Client;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        $userId = auth()->id();
        return [
            'address_id' => ['required', 'integer', Rule::exists('company_addresses', 'id')->where('company_id', $userId)],
            'entrance' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'employee_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'work_type' => ['required', 'string', 'min:3', 'max:255'],
            'is_emergency' => ['boolean'],
            'apartment' => ['required', 'string', 'max:255'],
            'project_number' => ['required', 'string', 'min:3', 'max:255'],
            'comment' => ['nullable', 'string'],
        ];
    }
}
