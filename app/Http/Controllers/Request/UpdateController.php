<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, CompanyRequest $companyRequest)
    {
        $validated = $request->validate([
            'company_id'      => ['sometimes', 'exists:company_users,id'],
            'address_id'      => ['sometimes', 'exists:company_addresses,id'],
            'entrance'        => ['nullable', 'integer'],
            'date'            => ['sometimes', 'date'],
            'time'            => ['sometimes'],
            'employee_name'   => ['nullable', 'string', 'max:255'],
            'work_type'       => ['sometimes', 'string', 'max:255'],
            'is_emergency'    => ['nullable', 'boolean'],
            'apartment'       => ['nullable', 'string', 'max:50'],
            'project_number'  => ['nullable', 'string', 'max:255'],
            'status'          => ['sometimes', 'string', 'max:50'],
        ]);
        $validated['is_emergency'] = $request->boolean('is_emergency');
        $companyRequest->update($validated);
        return redirect()->route('requests.index')->with('success', 'Заявка успешно обновлена.');
    }
}
