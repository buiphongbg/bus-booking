<?php

namespace App\Http\Controllers;

use App\Events\RouteUpdated;
use App\Models\Location;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
            $route_data = $request->only(['from', 'to', 'parent', 'midpoint_count']);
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
            $update_data = $request->only(['from', 'to', 'parent', 'midpoint_count']);
            $route->update($update_data);
            event(new RouteUpdated($route));
            return redirect(route('routes.index', ['parent' => $route->parent]));
        }
    }

    public function destroy(Route $route)
    {
        $route->delete();
        event(new RouteUpdated($route));
        return redirect()->route('routes.index')->withSuccess(__('Bus type delete successfully.'));
    }
}
