<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Models\TorqueRecord;
use App\Models\ManufacturingOrderHeader;

use Carbon\Carbon;

class DashboardController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'clean'])
        ];
    }

    public function index(Request $request)
    {
        $now = Carbon::now();
        $breakdown = array();

        $mo = ManufacturingOrderHeader::selectRaw('count(*) as count')
        ->whereYear('created_at', '=', $now->year)
        ->whereMonth('created_at', '=', $now->month)
        ->get();

        $breakdown[] = [
            'label' => 'MO',
            'count' => $mo[0]['count'],
            'link' => 'mo',
            'color' => '#b06ab3'
        ];

        $torque_record = TorqueRecord::selectRaw('count(*) as count')
        ->whereYear('created_at', '=', $now->year)
        ->whereMonth('created_at', '=', $now->month)
        ->get();

        $breakdown[] = [
            'label' => 'Torque Records',
            'count' => $torque_record[0]['count'],
            'link' => 'torque/record',
            'color' => '#b06ab3'
        ];
        return $breakdown;

        // TorqueRecord::where('created_at', '<', Carbon::now()->subDays(1))->delete();

    }

}
