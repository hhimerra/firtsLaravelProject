<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;


class EditController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(User $User)
    {
        return view('users.edit', compact('User'));
    }
}
