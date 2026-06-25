<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyAddress $companyAddress)
    {
        return view('address.show', compact('companyAddress'));
    }
}
