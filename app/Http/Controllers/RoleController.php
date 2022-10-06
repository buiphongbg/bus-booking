<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role_or_permission:Administrators|roles.index'])->only('index');
        $this->middleware(['role_or_permission:Administrators|roles.create'])->except('index');
    }

    public function index(Request $request)
    {
        $roles = Role::with('users')->get();
        return view('role.index', compact('roles'));
    }

    public function create()
    {
        return view('role.create' );
    }

    public function store(Request $request)
    {
        $rules = array(
            'name' => 'required|unique:roles,name'
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $roleData = $request->only(['name']);
            $route = new Role($roleData);
            $route->guard_name = 'web';
            $route->save();
            return redirect()->route('roles.index')->withSuccess(__('Create role successfully.'));
        }
    }

    public function edit(Role $role)
    {
        return view('role.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $rules = array(
            'name' => 'required|unique:roles,name,' . $role->id
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $updateData = $request->only(['name', 'to', 'parent', 'timer']);
            $role->update($updateData);
            return redirect(route('roles.index'));
        }
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->withSuccess(__('Bus type delete successfully.'));
    }

    public function rolePermissions()
    {
        $roles = Role::all();
        $colors = ['#fff2cc', '#dbdbdb', '#dbdbdb', '#ddebf7', '#d0cece', '#fce4d6', '#e2efda', '#f4b083', '#d0cece',
            '#9bc2e6', '#c65911', '#c65911', '#c65911'];
        $group_permissions = config('permission.permissions');
        return view('role.role_permissions', compact('roles', 'group_permissions', 'colors'));
    }

    public function updateRolePermissions(Request $request)
    {
        $roles = Role::all();

        foreach ($roles as $role) {
            $role->syncPermissions($request->input('role_permissions')[$role->id] ?? []);
        }

        return redirect(route('roles.permissions'));
    }
}
