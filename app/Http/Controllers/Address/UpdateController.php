<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Http\Requests\Address\UpdateRequest;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdateRequest $request, CompanyAddress $companyAddress)
    {
        $validated = $request->validated();
        $companyAddress->update($validated);
        return redirect()->route('addresses.index')->with('success', 'Address has been updated.');
    }
}
