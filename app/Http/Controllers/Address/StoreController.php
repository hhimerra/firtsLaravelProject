<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, CompanyAddress $companyAddress)
    {
        $validated = $request->validate([
            'address' => 'required',
        ]);
        CompanyAddress::query()->create($validated);
        return redirect()->route('addresses.index')->with('success', 'Address added successfully.');

    }
}
