<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class DestroyController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(User $User)
    {
        \App\Models\CompanyAddress::where('company_id', $User->id)->delete();
        \App\Models\CompanyRequest::where('company_id', $User->id)->delete();
        \App\Models\CompanyRequest::where('created_by', $User->id)->delete();
        $User->delete();
        return back()->with('success', 'Company user has been deleted');
    }
}
