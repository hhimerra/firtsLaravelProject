<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CompanyUser;
use Illuminate\Http\Request;

class DestroyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(CompanyUser $companyUser)
    {
        $companyUser->delete();
        return back()->with('success', 'Company user has been deleted');
    }
}
