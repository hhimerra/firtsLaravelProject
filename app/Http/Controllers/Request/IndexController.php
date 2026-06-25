<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $companyRequests = CompanyRequest::query()
            ->latest()
            ->paginate(10);
        return view('request.index', compact('companyRequests'));
    }
}
