<?php


namespace App\Services;


use App\Models\BusOrderDetail;
use App\Models\Holiday;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class RouteService
{
    public function getListStopLocations(Route $route)
    {
        $childRoutes = Route::where('parent', $route->id)->with(['from_location', 'to_location'])->get();
        $locations = $childRoutes->pluck('from_location');
        $locations = $locations->merge($childRoutes->pluck('to_location'))->unique()->sortBy('loc_id');
        $locations = $locations->toArray();
        $lastLocation = null;
        foreach ($locations as $index => $location) {
            if (!empty($lastLocation)) {
                $route = $childRoutes->where('from', $lastLocation['id'])->where('to', $location['id'])->first();
                if (!empty($route)) {
                    $locations[$index]['timer'] = $route->timer;
                }
            } else {
                $locations[$index]['timer'] = 0;
            }
            $lastLocation = $location;
        }
        return $locations;
    }

    public function getListRouteForSelect($searchKey, array $limitFromIds = []): array
    {
        if (!empty($searchKey)) {
            $locationIds = Location::where('name', 'LIKE', '%' . $searchKey . '%')->pluck('id')->toArray();
        }
        if (!empty($locationIds)) {
            $routes = Route::with(['from_location', 'to_location'])
                ->whereIn('from', $locationIds)->orWhereIn('to', $locationIds)->get();
            $groupByParent = $routes->groupBy('parent');
            $missingParentIds = [];
            foreach ($groupByParent as $parentId => $listRoute) {
                if ($routes->where('id', $parentId)->count() == 0) {
                    if (empty($limitFromIds) || in_array($parentId, $limitFromIds)) {
                        $missingParentIds[] = $parentId;
                    }
                }
            }
            if (!empty($missingParentIds)) {
                $parentRoutes = Route::with(['from_location', 'to_location'])->whereIn('id', $missingParentIds)->get();
                $routes = $routes->merge($parentRoutes);
            }
        } else {
            $routes = Route::with(['from_location', 'to_location'])->get();
        }
        if (!empty($limitFromIds)) {
            $routes = $routes->filter(function ($route) use ($limitFromIds) {
                return in_array($route->from, $limitFromIds) || $route->parent == 0;
            });
        }
        $returnData = [];
        $parentRoutes = $routes->where('parent', 0);
        /** @var Route $parentRoute */
        foreach ($parentRoutes as $parentRoute) {
            $childRoutes = $routes->where('parent', $parentRoute->id);
            if (!empty($limitFromIds)) {
                if (in_array($parentRoute->from, $limitFromIds) || (!empty($childRoutes) && $childRoutes->whereIn('from', $limitFromIds)->count() > 0)) {
                    $id = in_array($parentRoute->from, $limitFromIds) ? $parentRoute->id : 0;
                    $returnData[] = [
                        'id' => $id,
                        'text' => $parentRoute->name,
                        'disabled' => $id == 0
                    ];
                    if (!empty($childRoutes)) {
                        /** @var Route $childRoute */
                        foreach ($childRoutes as $childRoute) {
                            $id = in_array($childRoute->from, $limitFromIds) ? $childRoute->id : 0;
                            $returnData[] = [
                                'id' => $id,
                                'text' => '--- ' . $childRoute->name,
                                'disabled' => $id == 0
                            ];
                        }
                    }
                }
            } else {
                $returnData[] = [
                    'id' => $parentRoute->id,
                    'text' => $parentRoute->name
                ];
                if (!empty($childRoutes)) {
                    /** @var Route $childRoute */
                    foreach ($childRoutes as $childRoute) {
                        $returnData[] = [
                            'id' => $childRoute->id,
                            'text' => '--- ' . $childRoute->name
                        ];
                    }
                }
            }
        }
        return $returnData;
    }

    public function listByFromLocations(array $fromLocationIds): Collection
    {
        return Route::with(['from_location', 'to_location'])
            ->whereIn('from', $fromLocationIds)->get();
    }

    public function getRouteName(Route $route): string
    {
        return $this->getRouteNameByLocation($route->from, $route->to);
    }

    public function getRouteNameForOrder(BusOrderDetail $busOrderDetail): string
    {
        return $this->getRouteNameByLocation($busOrderDetail->start_location_id, $busOrderDetail->route->to);
    }

    public function getRouteNameByLocation(int $fromId, int $toId): string
    {
        try {
            /** @var Location $fromLocation */
            $fromLocation = Cache::tags('locations')->remember('location_' . $fromId, 60*30, function () use ($fromId, $toId) {
                $locations = Location::whereIn('id', [$fromId, $toId])->get();
                Cache::tags('locations')->remember('location_' . $toId, 60*30, function () use ($locations, $toId) {
                    return $locations->where('id', $toId)->first();
                });
                return $locations->where('id', $fromId)->first();
            });

            /** @var Location $toLocation */
            $toLocation = Cache::tags('locations')->remember('location_' . $toId, 60*30, function () use ($fromId, $toId) {
                $locations = Location::whereIn('id', [$fromId, $toId])->get();
                Cache::tags('locations')->remember('location_' . $fromId, 60*30, function () use ($locations, $fromId) {
                    return $locations->where('id', $fromId)->first();
                });
                return $locations->where('id', $toId)->first();
            });
            return $fromLocation->name . ' - ' . $toLocation->name;
        } catch (\Exception $exception) {
            Log::error('[GetRouteNameByLocation] Failed', [
                'from_id' => $fromId,
                'to_id' => $toId,
                'from_location' => $fromLocation ?? [],
                'to_location' => $toLocation ?? []
            ]);
            return '';
        }
    }

    public function getRoutesByLocation(int $fromId, int $toId, $limitFromIds = [])
    {
        $fromLocation = Location::find($fromId);
        if (!empty($fromLocation) && $fromLocation->main == 0) {
            $mainLocation = Location::where('loc_id', $fromLocation->loc_id)->where('main', 1)->first();
            $fromId = $mainLocation->id;
        }
        if (!empty($limitFromIds) && !in_array($fromId, $limitFromIds)) {
            if (!empty($mainLocation)) {
                $limitFromSubLocations = Location::whereIn('id', $limitFromIds)
                    ->where('main', 0)
                    ->where('loc_id', $mainLocation->loc_id)
                    ->count();
                if ($limitFromSubLocations == 0) {
                    return collect([]);
                }
            } else {
                return collect([]);
            }
        }
        return Route::where('from', $fromId)->where('to', $toId)->get();
    }

    public function getRouteHours(int $fromId, int $toId, int $busTypeId = 0, string $pickupDate = '')
    {
        $route_hours = $this->getRouteHoursByLocation(
            $fromId,
            $toId,
            $busTypeId,
            $pickupDate
        );

        if (empty($route_hours) || $route_hours->count() == 0) {
            // Check for not main location
            /** @var Location $from_location */
            $from_location = Location::find($fromId);
            if (!empty($from_location) && $from_location->main == 0) {
                $main_location = Location::where('loc_id', $from_location->loc_id)->where('main', 1)->first();
                if (!empty($main_location)) {
                    $route_hours = $this->getRouteHoursByLocation(
                        $main_location->id,
                        $toId,
                        $busTypeId,
                        $pickupDate
                    );
                    // Add sub-location timer
                    if (!empty($from_location->timer)) {
                        /** @var Location $to_location */
                        $to_location = Location::find($toId);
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
                    return $route_hours;
                }
            }
            return  new \stdClass();
        }

        return $route_hours;
    }

    public function getRouteHoursByLocation(int $from_id, int $to_id, int $bus_type_id = 0, $pickup_date = '')
    {
        $routes = Route::where([
            'from' => $from_id,
            'to' => $to_id
        ])->get();

        return $this->_getRouteHours($routes, $bus_type_id, $pickup_date);
    }

    public function getRouteHoursByRoute(int $route_id, int $bus_type_id = 0, $pickup_date = '')
    {
        $routes = Route::where('id', $route_id)->get();
        return $this->_getRouteHours($routes, $bus_type_id, $pickup_date);
    }

    public function getRouteHoursByRoutes(array $route_ids, $bus_type_id = 0, $pickup_date = '')
    {
        $routes = Route::whereIn('id', $route_ids)->get();
        return $this->_getRouteHours($routes, $bus_type_id, $pickup_date);
    }

    public function checkHoliday(string $check_date)
    {
        return Cache::tags('check_holiday')->remember('holiday_for_' . $check_date, 60 * 10, function () use ($check_date) {
            return Holiday::where('start_date', '<=', $check_date)
                ->where('end_date', '>=', $check_date)->first();
        });
    }

    private function _getRouteHours($routes, int $bus_type_id = 0, $pickup_date = '')
    {
        if (!empty($routes)) {
            $holiday = $this->checkHoliday($pickup_date);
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
}
