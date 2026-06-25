<?php

namespace App\Http\Controllers\Login;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:5',
        ]);
        if(auth()->attempt($validated)) {
            $request->session()->regenerate();
            return redirect()->intended(route('requests.index'));
        }
        return back()->withErrors(['email' => 'неверный логин или пароль.']);
    }

}
