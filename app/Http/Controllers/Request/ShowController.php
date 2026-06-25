<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyRequest $companyRequest)
    {
        return view('request.show', compact('companyRequest'));
    }
}
