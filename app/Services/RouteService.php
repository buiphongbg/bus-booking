<?php


namespace App\Services;


use App\Models\Location;
use App\Models\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;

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
        try {
            /** @var Location $fromLocation */
            $fromLocation = Cache::tags('locations')->remember('location_' . $route->from, 60*30, function () use ($route) {
                $locations = Location::whereIn('id', [$route->from, $route->to])->get();
                Cache::tags('locations')->remember('location_' . $route->to, 60*30, function () use ($locations, $route) {
                    return $locations->where('id', $route->to)->first();
                });
                return $locations->where('id', $route->from)->first();
            });

            /** @var Location $toLocation */
            $toLocation = Cache::tags('locations')->remember('location_' . $route->to, 60*30, function () use ($route) {
                $locations = Location::whereIn('id', [$route->from, $route->to])->get();
                Cache::tags('locations')->remember('location_' . $route->from, 60*30, function () use ($locations, $route) {
                    return $locations->where('id', $route->from)->first();
                });
                return $locations->where('id', $route->to)->first();
            });
            return $fromLocation->name . ' - ' . $toLocation->name;
        } catch (\Exception $exception) {
            Log::error('[GetRouteName] Failed', [
                'route' => $route->toArray(),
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
            return collect([]);
        }
        return Route::where('from', $fromId)->where('to', $toId)->get();
    }
}
