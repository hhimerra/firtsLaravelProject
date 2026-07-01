<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreRequest;
use App\Models\CompanyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request) : RedirectResponse{
        $data = $request->validated();
        $data['company_id'] = auth()->id();
        $data['created_by'] = auth()->id();
        CompanyRequest::query()->create($data);
        return redirect()->route('client.index');
    }
}
