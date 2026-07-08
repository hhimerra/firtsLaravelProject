<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use Illuminate\Http\Request;

class CreateController extends Controller
{
    public function __invoke(){
        $userId = auth()->id();
        $addresses = CompanyAddress::query()->where('company_id', $userId)->get();

        $now = now();
        $hour = (int) $now->format('H');
        $min = (int) $now->format('i');
        $day = (int) $now->format('N');
        $isWeekend = $day >= 6;
        $isBefore15 = $hour < 15 || ($hour === 15 && $min === 0);
        $isWorkTime = !$isWeekend && $hour >= 9 && $isBefore15;

        $blocked = !$isWorkTime;

        $minDate = $now->copy();
        $skip = $isWorkTime ? 1 : 2;
        $minDate->addDays($skip);
        while (in_array((int) $minDate->format('N'), [6, 7])) {
            $minDate->addDay();
        }

        return view('client.create.index', compact('addresses', 'blocked') + ['minDate' => $minDate->format('Y-m-d')]);
    }
}
