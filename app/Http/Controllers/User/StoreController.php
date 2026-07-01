<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreRequest;
use App\Models\CompanyUser;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(storeRequest $request, CompanyUser $companyUser)
    {
        $validated = $request->validated();
        CompanyUser::query()->create($validated);
        return redirect()->route('users.index')->with('success','user created');
    }
}
