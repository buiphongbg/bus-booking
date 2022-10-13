<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Location;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['role_or_permission:Administrators|users.index'])->only('index');
        $this->middleware(['role_or_permission:Administrators|users.create'])->except('index');
    }

    public function index()
    {
        $users = User::with('roles')->paginate(10);
        return view('user.listing', compact('users'));
    }

    public function create()
    {
        $roles = Role::pluck('name', 'id');
        $locations = Location::pluck('name', 'id');
        return view('user.create', compact('roles', 'locations'));
    }

    public function store(Request $request)
    {
        $rules = array(
            'name'       => 'required',
            'email'      => 'required|email',
            'password'   => 'required',
            'status'     => 'required',
            'location_id' => 'required',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $user_data = $request->only(['name', 'email', 'password', 'status', 'location_id']);
            $user_data['password'] = bcrypt($user_data['password']);
            $user = new User($user_data);
            $user->save();

            if (!empty($request->role_ids)) {
                $roles = Role::whereIn('id', $request->role_ids)->get();
                $user->syncRoles($roles);
            }

            return redirect()->route('users.index')->withSuccess(__('Create user successfully.'));
        }
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name', 'id');
        $user_role_ids = $user->roles->pluck('id')->toArray();
        $locations = Location::pluck('name', 'id');
        return view('user.edit', compact('user', 'roles', 'user_role_ids', 'locations'));
    }

    public function update(Request $request, User $user)
    {
        $rules = array(
            'name'       => 'required',
            'email'      => 'required|email',
        );
        $validator = Validator::make($request->input(), $rules);

        // process the login
        if ($validator->fails()) {
            return redirect()->back()->withInput()->withErrors($validator);
        } else {
            $update_data = $request->only(['name', 'email', 'status', 'location_id']);
            if (!empty($request->input('password'))) {
                $update_data['password'] = bcrypt($request->input('password'));
            }
            $user->update($update_data);

            if (!empty($request->role_ids)) {
                $roles = Role::whereIn('id', $request->role_ids)->get();
                $user->syncRoles($roles);
            }

            return redirect(route('users.index'));
        }
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->withSuccess(__('User delete successfully.'));
    }
}
