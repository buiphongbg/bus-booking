
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">User Listing</a></li>
        </ul>
        <!-- END Navigation info -->

        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th><i class="fa fa-user"></i> Username</th>
                    <th class="hidden-xs hidden-sm hidden-md"><i class="fa fa-envelope-o"></i> Email</th>
                    <th><i class="fa fa-bolt"></i> Location</th>
                    <th><i class="fa fa-bolt"></i> Role</th>
                    <th><i class="fa fa-bolt"></i> Status</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="text-center hidden-xs hidden-sm">{{ $user->id }}</td>
                        <td><a href="javascript:void(0)">{{ $user->name }}</a></td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $user->email }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $user->location->name }}</td>
                        <td>
                            {{ !empty($user->roles) ? implode(', ', $user->roles->pluck('name')->toArray()) : '' }}
                        </td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $user->status == true ? "Active" : "In-active" }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('users.edit', $user) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('users.destroy', $user) }}" class="d-inline">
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
        <div class="d-flex justify-content-center">
            {!! $users->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
