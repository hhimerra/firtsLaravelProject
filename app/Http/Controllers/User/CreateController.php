<?php

namespace App\Http\Controllers\User;
use App\Models\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CreateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()->route('users.index')->with('success', 'пользователь успешно создан');
    }
}
