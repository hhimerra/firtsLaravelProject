<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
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
        return view('address.create', compact('companies'));
    }
}
