@extends('layouts.master')
@section('title', 'Role Management')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Role management') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-6">
                    {{ __('List roles and members') }}
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{ route('roles.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Create role') }}</a>
                </div>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center">{{ __('Role id') }}</th>
                    <th>{{ __('Role') }}</th>
                    <th>{{ __('Members') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td class="text-center">{{ $role->id }}</td>
                        <td>{{ $role->name }}</td>
                        <td>
                            {{ !empty($role->users) ? implode(', ', $role->users->pluck('name')->toArray()) : '' }}
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('roles.edit', $role) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('roles.destroy', $role) }}" class="d-inline" onsubmit="return confirm('Confirm delete role?')">
                                    @method('delete')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
@stop
