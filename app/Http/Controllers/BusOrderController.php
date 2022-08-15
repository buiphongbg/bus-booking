<?php

namespace App\Http\Controllers;

use App\Models\ListBusOrder;
use App\Http\Requests\StoreListXeOrderRequest;
use App\Http\Requests\UpdateListXeOrderRequest;

class BusOrderController extends Controller
{
    public function lockManagement()
    {
        return view('bus_order.lock_management');
    }
}
