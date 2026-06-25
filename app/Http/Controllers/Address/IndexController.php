<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $companyAddresses = CompanyAddress::query()
            ->latest()
            ->paginate(10);
        return view('address.index', compact('companyAddresses'));
    }
}
