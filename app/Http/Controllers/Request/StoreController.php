<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Request\StoreRequest;
use App\Models\CompanyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_emergency'] = $request->boolean('is_emergency');
        $validated['created_by'] = auth()->id();
        CompanyRequest::query()->create($validated);
        return redirect()->route('requests.index')->with('success', 'Заявка успешно добавлена.');
    }
}
