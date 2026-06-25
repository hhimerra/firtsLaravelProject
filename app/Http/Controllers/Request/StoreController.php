<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_id'      => ['required'],
            'address_id'      => ['required'],
            'entrance'        => ['nullable', 'integer'],
            'date'            => ['required', 'date'],
            'time'            => ['required'],
            'employee_name'   => ['nullable', 'string', 'max:255'],
            'work_type'       => ['required', 'string', 'max:255'],
            'is_emergency'    => ['nullable', 'boolean'],
            'apartment'       => ['nullable', 'string', 'max:50'],
            'project_number'  => ['nullable', 'string', 'max:255'],
        ]);
        $validated['is_emergency'] = $request->boolean('is_emergency');
        $validated['created_by'] = auth()->id();
        CompanyRequest::query()->create($validated);
        return redirect()->route('requests.index')->with('success', 'Заявка успешно добавлена.');
    }
}
