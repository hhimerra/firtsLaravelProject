<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Request\UpdateRequest;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdateRequest $request, CompanyRequest $companyRequest)
    {
        $validated = $request->validated();
        $validated['is_emergency'] = $request->boolean('is_emergency');
        $companyRequest->update($validated);
        return redirect()->route('requests.index')->with('success', 'Заявка успешно обновлена.');
    }
}
