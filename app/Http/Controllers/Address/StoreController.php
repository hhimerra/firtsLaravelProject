<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\StoreRequest;
use App\Models\CompanyAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(StoreRequest $request, CompanyAddress $companyAddress): RedirectResponse
    {
        $validated = $request->validated();
        CompanyAddress::query()->create($validated);
        return redirect()->route('addresses.index')->with('success', 'Address added successfully.');

    }
}
