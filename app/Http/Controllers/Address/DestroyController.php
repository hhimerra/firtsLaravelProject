<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class DestroyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyAddress $companyAddress)
    {
        $companyAddress->delete();

        return back()->with('success', 'адрес был удален!');
    }
}
