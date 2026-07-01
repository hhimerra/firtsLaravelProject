<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;
use App\Models\User;

class EditController extends Controller
{
    /**a
     * Handle the incoming request.
     */
    public function __invoke(CompanyAddress $companyAddress)
    {
        $companies = User::query()->where('role','ROLE_USER')->pluck('login', 'id');
        return view('address.edit', compact('companyAddress', 'companies'));
    }
}
