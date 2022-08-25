<?php

namespace App\Http\Controllers;

use App\Events\RouteUpdated;
use App\Models\BusOrderDetail;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use JetBrains\PhpStorm\ArrayShape;

class RouteController extends Controller
{
    public function index(Request $request)
    {
        $routes = Route::where('parent', $request->input('parent', 0))
            ->with('from_location', 'to_location')->paginate(15);
        $parent_route = null;
        if (!empty($request->input('parent'))) {
            $parent_route = Route::find($request->input('parent'));
        }
        return view('route.listing', compact('routes', 'parent_route'));
    }

    public function create()
    {
        $parent_routes = Route::where('parent', 0)->with('from_location', 'to_location')->get();
        $locations = Location::all();
        return view('route.create', compact('parent_routes', 'locations'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'from' => 'required',
            'to' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $route_data = $request->only(['from', 'to', 'parent', 'timer']);
            $route = new Route($route_data);
            $route->save();
            event(new RouteUpdated($route));
            return redirect()->route('routes.index', ['parent' => $route->parent])->withSuccess(__('Create route successfully.'));
        }
    }

    public function edit(Route $route)
    {
        $parent_routes = Route::where('parent', 0)->with('from_location', 'to_location')->get();
        $locations = Location::all();
        return view('route.edit', compact('route', 'parent_routes', 'locations'));
    }

    public function update(Request $request, Route $route)
    {
        $rules = array(
            'from' => 'required',
            'to' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['from', 'to', 'parent', 'timer']);
            $route->update($update_data);
            event(new RouteUpdated($route));
            return redirect(route('routes.index', ['parent' => $route->parent]));
        }
    }

    public function destroy(Route $route)
    {
        DB::beginTransaction();
        try {
            $list_route_ids = [$route->id];
            $child_routes = Route::where('parent', $route->id)->get();
            if ($child_routes->count() > 0) {
                $list_route_ids = array_merge($list_route_ids, $child_routes->pluck('id')->toArray());
            }
            BusOrderDetail::whereIn('route_id', $list_route_ids)->delete();
            RouteHour::whereIn('route_id', $list_route_ids)->delete();
            ListBusOrder::whereIn('route_id', $list_route_ids)->delete();
            Route::whereIn('id', $list_route_ids)->delete();

            DB::commit();
            event(new RouteUpdated($route));
            return [
                'success' => true,
                'message' => ''
            ];
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[DestroyRoute] ' . $exception->getMessage(), [
                'file' => $exception->getFile() . ':' . $exception->getLine()
            ]);
            return [
                'success' => false,
                'message' => __('Đã có lỗi xảy ra, vui lòng thử lại sau.')
            ];
        }
    }

    #[ArrayShape([
        'child_route' => 'int',
        'route_hours' => "int",
        'booking' => "int"])
    ]
    public function checkRelateData(Route $route): array
    {
        $childRoutes = Route::where('parent', $route->id)->get();
        $route_hours = RouteHour::where('route_id', $route->id)->count();
        $booking = BusOrderDetail::where('route_id', $route->id)->count();
        return [
            'child_route' => $childRoutes->count(),
            'route_hours' => $route_hours,
            'booking' => $booking
        ];
    }
}
