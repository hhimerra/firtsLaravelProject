<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\CompanyUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'newPassword' => 'required|min:5',
            'confirmPassword' => 'required|same:newPassword',
        ]);
        $user = auth()->user();
        $user->update(['password' => $request->newPassword]);

        return back()->with('success', 'Your password has been updated.');
    }
}
