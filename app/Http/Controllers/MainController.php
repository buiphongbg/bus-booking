<?php

namespace App\Http\Controllers;


use App\Models\Agent;
use App\Models\Customer;
use App\Models\ListBusOrder;
use App\Services\BookingService;
use App\Services\RouteService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use JetBrains\PhpStorm\ArrayShape;

class MainController extends Controller
{
    protected RouteService $routeService;
    protected BookingService $bookingService;

    public function __construct(RouteService $routeService,
                                BookingService $bookingService)
    {
        $this->routeService = $routeService;
        $this->bookingService = $bookingService;
    }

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
        $this->bookingService->getListBusesByDate('2022-10-08');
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

        $availableRoutes = $this->bookingService->getListBusesByDate($filterDate);
        $busOrders = ListBusOrder::with(['bus_type', 'routeHour', 'route'])
            ->where('date_to_start', $filterDate)
            ->get()->groupBy('route_id');

        $availableRoutes = $availableRoutes->groupBy('route_id')->map(function ($routeHours, $routeId) use ($busOrders) {
            $routeHour = $routeHours->first();
            return collect([
                'route_id' => $routeHour->route_id,
                'route_name' => $this->routeService->getRouteName($routeHour->route),
                'booked_seats' => !empty($busOrders[$routeHour->route_id]) ? $busOrders[$routeHour->route_id]->sum('booked_seats') : 0,
                'reserved_seats' => !empty($busOrders[$routeHour->route_id]) ? $busOrders[$routeHour->route_id]->sum('reserved_seats') : 0,
                'buses' => array_merge(...($routeHours->map(function ($routeHour) use ($routeId, $busOrders) {
                    $hourBuses = !empty($busOrders[$routeId]) ?
                        $busOrders[$routeId]->where('route_id', $routeHour->route_id)
                            ->where('route_hour_id', $routeHour->id)
                        : null;
                    $buses = [];
                    for ($index = 1; $index <= $routeHour->quantity; $index ++) {
                        $index = Str::padLeft($index, 2, '0');
                        $busOrder = !empty($hourBuses) ?
                            $hourBuses->where('bus_index', $index)->first()
                            : null;
                        $buses[] = [
                            'route_name' => $this->routeService->getRouteName($routeHour->route),
                            'hour' => $routeHour->hour,
                            'booked_seats' => $busOrder->booked_seats ?? 0,
                            'reserved_seats' => $busOrder->reserved_seats ?? 0,
                            'bus_index' => $index,
                            'bus_type' => $routeHour->busType->name,
                            'remaining_seats' => $routeHour->busType->seat_quantity -
                                (($busOrder->booked_seats ?? 0) + ($busOrder->reserved_seats ?? 0))
                        ];
                    }
                    return $buses;
                })->toArray()))
            ]);
        });

        $view = View::make('report.booking_statistic', compact('availableRoutes'));
        return [
            'view_content' => $view->render()
        ];
    }
}
