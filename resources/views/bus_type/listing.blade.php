
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Bus type listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="text-right">
                <a href="{{ route('bus-types.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Add bus type') }}</a>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small"></th>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th><i class="fa fa-user"></i> {{ __('Name') }}</th>
                    <th class="hidden-xs hidden-sm hidden-md"><i class="fa fa-envelope-o"></i> {{ __('Seat quantity') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bus_types as $bus_type)
                    <tr>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('bus-types.edit', $bus_type) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('bus-types.destroy', $bus_type) }}" class="d-inline" onsubmit="return confirm('{{ __('Confirm delete bus type?') }}')">
                                    @method('delete')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></button>
                                </form>
                            </div>
                        </td>
                        <td class="text-center hidden-xs hidden-sm">{{ $bus_type->id }}</td>
                        <td><a href="javascript:void(0)">{{ $bus_type->name }}</a></td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $bus_type->seat_quantity }}</td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {!! $bus_types->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
