<?php


namespace App\Services;


use App\Models\Route;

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
}
