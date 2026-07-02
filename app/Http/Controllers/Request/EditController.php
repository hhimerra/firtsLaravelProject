<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EditController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyRequest $companyRequest): View
    {
        return view('request.edit', compact('companyRequest'));
    }
}
