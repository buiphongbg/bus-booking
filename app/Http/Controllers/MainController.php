<?php

namespace App\Http\Controllers;



use App\Models\Agent;
use App\Models\Customer;
use App\Models\ListBusOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use JetBrains\PhpStorm\ArrayShape;

class MainController extends Controller
{
    public function index()
    {
        return view('empty');
    }

    public function start()
    {
        return view('welcome');
    }

    public function dashboard()
    {
        $totalCustomer = Customer::count();
        return view('dashboard', compact('totalCustomer'));
    }

    public function booking(){
        return view('booking.index');
    }

    public function checkAgentCode(Request $request)
    {
        if (!empty($request->input('agent_code'))) {
            if (Agent::where('code', $request->input('agent_code'))->where('status', 1)->count() > 0) {
                return [
                    'success' => true,
                    'message' => '',
                    'url' => route('login')
                ];
            }
        }

        return [
            'success' => false,
            'message' => __('Incorrect code')
        ];
    }

    #[ArrayShape(['view_content' => "string"])]
    public function bookingStatistic(Request $request): array
    {
        $filterDate = $request->input('date');
        if (empty($filterDate)) {
            $filterDate = Carbon::now()->toDateString();
        } else {
            $filterDate = Carbon::createFromFormat('d-m-Y', $filterDate)->toDateString();
        }

        $busOrders = ListBusOrder::with(['bus_type', 'routeHour', 'route'])->where('date_to_start', $filterDate)->get();
        $reportData = $busOrders->groupBy('route_id');
        $view = View::make('report.booking_statistic', compact('busOrders'));
        return [
            'view_content' => $view->render()
        ];
    }
}
