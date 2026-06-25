<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;

class DestroyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyRequest $companyRequest)
    {
        $companyRequest->delete();

        return back()->with('success', 'заявка была удалена');
    }
}
