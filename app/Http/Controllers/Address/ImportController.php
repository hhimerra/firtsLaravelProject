<?php

namespace App\Http\Controllers\Address;

use App\Http\Controllers\Controller;
use App\Imports\AddressesImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function __invoke(Request $request){
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);
        $import = new AddressesImport();
        $file = $request->file('file');
        $result = Excel::import($import, $file);
        return redirect()->route('addresses.index')
            ->with('success', 'Address import successfully.')
            ->with('added', $import->addedCount)
            ->with('skipped', $import->skippedCount);
    }
}

