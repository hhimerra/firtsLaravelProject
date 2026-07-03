<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShowImportController extends Controller
{
    public function __invoke(): View {
        return view('address.import');
    }
}
