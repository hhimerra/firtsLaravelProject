<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateRequest;
use App\Models\CompanyUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UpdateController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UpdateRequest $request, CompanyUser $companyUser)
    {
        $validated = $request->validated();
        if(empty($validated['password'])) {
            unset($validated['password']);
        }
            else{
                $validated['password'] = Hash::make($validated['password']);
            }
        $companyUser->update($validated);
        return redirect()->route('users.index')->with('success', 'user was successfully updated');
    }
}
