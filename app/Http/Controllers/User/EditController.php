<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CompanyUser;


class EditController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyUser $companyUser)
    {
        return view('users.edit', compact('companyUser'));
    }
}
