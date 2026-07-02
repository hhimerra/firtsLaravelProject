<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;

class ShowController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(User $User)
    {
        return view('users.show', compact('User'));
    }
}
