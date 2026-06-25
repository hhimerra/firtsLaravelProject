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
        $validated = $request->validate([
            'login'    => ['required', 'string', 'max:255', 'unique:company_users,login'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:company_users,email'],
            'password' => ['required', 'string', 'min:5'], // Поле password автоматически захешируется моделью!
            'role'     => ['nullable', 'string'], // По умолчанию запишется ROLE_USER из миграции, если пусто
        ]);
        User::query()->create($validated);
        return redirect()->route('users.index')->with('success', 'пользователь успешно создан');
    }
}
