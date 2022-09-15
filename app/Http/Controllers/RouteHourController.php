<?php

namespace App\Http\Controllers;

use App\Models\BusType;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RouteHourController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $routes = Route::where('parent', 0)
            ->with(['child_routes', 'child_routes.from_location', 'child_routes.to_location', 'from_location', 'to_location'])
            ->paginate(15);
        $bus_types = BusType::all();
        $weekdays = [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday'
        ];

        return view('route_hour.index', compact('routes', 'bus_types', 'weekdays'));
    }

    public function listRouteHours(Request $request): array
    {
        return [
            'success' => true,
            'route_hours' => RouteHour::where('route_id', $request->input('route_id'))
                ->orderBy('hour')->get()
        ];
    }

    public function store(Request $request)
    {
        $data = $request->only([
            'hour', 'quantity', 'bus_type_id', 'route_id', 'price', 'is_holiday', 'recurrence_type', 'recurrence_value'
        ]);
        $data = $this->_formatUpdateData($data);

        $route_hour = RouteHour::create($data);

        return [
            'success' => true,
            'route_hour' => $route_hour
        ];
    }

    public function update(Request $request, RouteHour $route_hour)
    {
        $data = $request->only([
            'hour', 'quantity', 'bus_type_id', 'price', 'is_holiday', 'recurrence_type', 'recurrence_value'
        ]);
        $data = $this->_formatUpdateData($data);

        $route_hour->update($data);

        return [
            'success' => true,
            'route_hour' => $route_hour
        ];
    }

    public function destroy(Request $request, RouteHour $routeHour): array
    {
        $routeHour->delete();
        return [
            'success' => true,
            'route_id' => $routeHour->route_id
        ];
    }

    public function ajaxGetAll(Request $request): array
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->input('pickup_date'))->toDateString();
        $holiday = $this->bookingService->checkHoliday($pickup_date);

        if (!empty($request->input('route_id'))) {
            $route_hours = $this->_getRouteHoursByRoute(
                (int)$request->input('route_id'),
                (int)$request->input('bus_type_id', 0),
                $pickup_date
            );
        } else {
            $route_hours = $this->_getRouteHoursByLocation(
                (int)$request->input('from_id'),
                (int)$request->input('to_id'),
                (int)$request->input('bus_type_id', 0),
                $pickup_date
            );

            if (empty($route_hours) || $route_hours->count() == 0) {
                // Check for not main location
                /** @var Location $from_location */
                $from_location = Location::find($request->input('from_id'));
                if (!empty($from_location) && $from_location->main == 0) {
                    $main_location = Location::where('loc_id', $from_location->loc_id)->where('main', 1)->first();
                    if (!empty($main_location)) {
                        $route_hours = $this->_getRouteHoursByLocation(
                            $main_location->id,
                            $request->input('to_id'),
                            $request->input('bus_type_id'),
                            $pickup_date
                        );
                        // Add sub-location timer
                        if (!empty($from_location->timer)) {
                            /** @var Location $to_location */
                            $to_location = Location::find($request->input('to_id'));
                            $direction = 1;
                            if ($to_location->loc_id < $from_location->loc_id) {
                                $direction = -1;
                            }
                            if (Str::contains($from_location->timer, '-')) {
                                $direction *= -1;
                            }
                            $diff_seconds = strtotime(str_replace('-', '', $from_location->timer)) - strtotime('TODAY');
                            $route_hours_with_timer = [];
                            foreach ($route_hours as $hour => $id) {
                                $hour = Carbon::parse($hour)->addSeconds($direction * $diff_seconds)->toTimeString();
                                $route_hours_with_timer[$hour] = $id;
                            }
                            $route_hours = $route_hours_with_timer;
                        }
                        return [
                            'is_holiday' => !empty($holiday),
                            'route_hours' => $route_hours
                        ];
                    }
                }
                return [
                    'is_holiday' => !empty($holiday),
                    'route_hours' => new \stdClass()
                ];
            }
        }

        return [
            'is_holiday' => !empty($holiday),
            'route_hours' => $route_hours
        ];
    }

    private function _getRouteHoursByLocation(int $from_id, int $to_id, int $bus_type_id = 0, $pickup_date = '')
    {
        $routes = Route::where([
            'from' => $from_id,
            'to' => $to_id
        ])->get();

        return $this->_getRouteHours($routes, $bus_type_id, $pickup_date);
    }

    private function _getRouteHoursByRoute(int $route_id, int $bus_type_id = 0, $pickup_date = '')
    {
        $routes = Route::where('id', $route_id)->get();
        return $this->_getRouteHours($routes, $bus_type_id, $pickup_date);
    }

    private function _getRouteHours($routes, int $bus_type_id = 0, $pickup_date = '')
    {
        if (!empty($routes)) {
            $holiday = $this->bookingService->checkHoliday($pickup_date);
            $is_holiday = !empty($holiday);
            $weekday = Carbon::parse($pickup_date)->format('w');

            $query = RouteHour::whereIn('route_id', $routes->pluck('id')->toArray());
            if (!empty($bus_type_id)) {
                $query->where('bus_type_id', $bus_type_id);
            }
            if (!$is_holiday) {
                $query->where(function ($query) {
                    $query->where('is_holiday', 0)
                        ->orWhere('is_holiday', null);
                });
            } else {
                $query->where('is_holiday', 1);
            }
            $route_hours = $query->orderBy('hour')
                ->get()->groupBy('hour');
            return $route_hours->map(function ($hours) use ($is_holiday, $weekday) {
                if ($is_holiday) {
                    $hour_ids = [];
                    $group_by_route = $hours->groupBy('route_id');
                    foreach ($group_by_route as $items) {
                        $hour_ids[] = $items->sortByDesc('is_holiday')->first()->id;
                    }
                    $valid_hours = $hours->whereIn('id', $hour_ids);
                } else {
                    $valid_hours = $hours;
                }
                if ($valid_hours->whereNotNull('recurrence_value')->count() > 0) {
                    $recurrence_hours = $valid_hours->whereNotNull('recurrence_value')->filter(function ($hour) use ($weekday) {
                        return in_array($weekday, $hour->recurrence_value);
                    });
                    if ($recurrence_hours->count() > 0) {
                        $valid_hours = $recurrence_hours;
                    } else {
                        $valid_hours = $valid_hours->whereNull('recurrence_value');
                    }
                }

                return !empty($valid_hours) ? implode('|', $valid_hours->pluck('id')->toArray()) : '';
            })->filter(function ($value) {
                return !empty($value);
            });
        }
        return null;
    }

    private function _formatUpdateData($data)
    {
        if (empty($data['is_holiday'])) {
            $data['is_holiday'] = 0;
        }
        $data['recurrence_value'] = array_filter($data['recurrence_value'], fn($value) => !is_null($value));
        if (empty($data['recurrence_value'])) {
            $data['recurrence_type'] = null;
            $data['recurrence_value'] = null;
        }
        return $data;
    }
}
