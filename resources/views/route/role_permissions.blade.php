@extends('layouts.master')
@section('title', 'Role Permission')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Route listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-6">
                </div>
                <div class="col-md-6 text-right">

                </div>
            </div>
        </div>
        <form method="post" action="{{ route('roles.update_permissions') }}">
            @csrf
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th colspan="2">{{ __('Features/Roles') }}</th>
                        @if(!empty($roles))
                            @foreach($roles as $role)
                                <th>{{ $role->name }}</th>
                            @endforeach
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($group_permissions as $group => $permissions)
                        <tr>
                            <td rowspan="{{ count($permissions) + 1 }}">{{ $group }}</td>
                            <td></td>
                            @if(!empty($roles))
                                @foreach($roles as $role)
                                    <td></td>
                                @endforeach
                            @endif
                        </tr>
                        @foreach($permissions as $permission)
                            <tr>
                                <td>{{ $permission['title'] ?? $permission['name'] }}</td>
                                @if(!empty($roles))
                                    @foreach($roles as $role)
                                        <td>
                                            <input type="checkbox"
                                                   @if($role->hasPermissionTo($permission['name']))
                                                   checked
                                                   @endif
                                                   name="role_permissions[{{ $role->id }}][]"
                                                   value="{{ $permission['name'] }}"/>
                                        </td>
                                    @endforeach
                                @endif
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
            <div class="text-center">
                <button type="button" class="btn btn-sm btn-default">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-sm btn-primary">{{ __('Update') }}</button>
            </div>
        </form>
    </div>
@stop
