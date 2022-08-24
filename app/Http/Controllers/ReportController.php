<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\BusType;
use App\Models\ListBusOrder;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $busTypes = BusType::pluck('name', 'id');
        $agents = Agent::pluck('name', 'id');

        $listBusOrders = ListBusOrder::with([
                'route', 'route.from_location', 'route.to_location', 'bus_type', 'order_details'
            ])
            ->get()->groupBy('route_id');
        $listBusOrders = $listBusOrders->map(function ($items) {
            return $items->groupBy(function ($item) {
                return is_numeric($item->start_time) ? date('d/m/Y H:i', $item->start_time) : $item->start_time;
            });
        });
        return view('report.index', compact('listBusOrders', 'busTypes', 'agents'));
    }
}
