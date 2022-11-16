@extends('layouts.master')
@section('title', 'Bus Drivers')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Bus Drivers listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="text-right">
                <a href="{{ route('bus-driver.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Add More Bus Driver') }}</a>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Personal ID') }}</th>
                    <th>{{ __('Driver License') }}</th>
                    <th>{{ __('License Expire') }}</th>
                    <th>{{ __('Phone Number') }}</th>
                    <th>{{ __('Last Location') }}</th>
                    <th>{{ __('Current Location') }}</th>
                    <th>{{ __('Work Status') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Start Date') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($bus_drivers as $item)
                    <tr>
                        <td class="text-center hidden-xs hidden-sm">{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->seat_quantity }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->license }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ \Carbon\Carbon::parse($item->license_exp)->format("d-m-Y") }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->phone }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->location->name ?? '' }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->current_location_obj->name ?? '' }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ \App\Models\BusDriver::STATUS[$item->work_status] ?? $item->work_status }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ ($item->status) ? "Available" : "Not Available" }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ \Carbon\Carbon::parse($item->start_date)->format("d-m-Y") }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('bus-driver.edit', $item) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('bus-types.destroy', $item) }}" class="d-inline" onsubmit="return confirm('{{ __('Confirm delete bus type?') }}')">
                                    @method('delete')
                                    @csrf

                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {!! $bus_drivers->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
