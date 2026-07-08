<?php

namespace App\Http\Controllers\Request;

use App\Http\Controllers\Controller;
use App\Models\CompanyAddress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(Request $request): View
    {
        $companies = User::query()->where('role', 'ROLE_USER')->pluck('login', 'id');
        $addresses = CompanyAddress::query()->pluck('address', 'id');

        $now = now();
        $hour = (int) $now->format('H');
        $min = (int) $now->format('i');
        $day = (int) $now->format('N'); // 1=Mon, 7=Sun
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

        $minDateStr = $minDate->format('Y-m-d');

        return view('request.create', compact('companies', 'addresses', 'blocked') + ['minDate' => $minDateStr]);
    }
}
