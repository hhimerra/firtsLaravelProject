<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $companies = User::query()->where('role','ROLE_USER')->pluck('login', 'id');
        $addresses = CompanyAddress::query()->pluck('address', 'id');
        return view('request.create', compact( 'companies', 'addresses'));
    }
}
