<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, CompanyAddress $companyAddress)
    {
        $validated = $request->validate([
            'Address' => 'required|min:3|string',
        ]);
        $companyAddress->update($validated);
        return redirect()->route('addresses.index')->with('success', 'Address has been updated.');
    }
}
