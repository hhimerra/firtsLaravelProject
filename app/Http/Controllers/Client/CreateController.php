<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class CreateController extends Controller
{
    public function __invoke(){
        $userId = auth()->id();
        $addresses = CompanyAddress::query()->where('company_id', $userId)->get();
        return view('client.create.index', compact('addresses'));
    }
}
