<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use App\Models\CompanyRequest;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    //
    public function __invoke(Request $request)
    {
        $userId = auth()->id();
        $addresses = CompanyAddress::query()->where('company_id', $userId)->get();
        $requests = CompanyRequest::query()->where('company_id', $userId)->get();
        return view('client.index', compact('addresses', 'requests'));
    }
}
