
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Bus listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="text-right">
                <a href="{{ route('bus.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Add More Bus') }}</a>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th>{{ __('Plate number') }}</th>
                    <th>{{ __('Registration') }}</th>
                    <th>{{ __('Expire') }}</th>
                    <th>{{ __('Bus Type') }}</th>
                    <th>{{ __('Last Location') }}</th>
                    <th>{{ __('Current Location') }}</th>
                    <th>{{ __('Work Status') }}</th>
                    <th>{{ __('Status') }}</th>

                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($buses as $item)
                    <tr>
                        <td class="text-center hidden-xs hidden-sm">{{ $item->id }}</td>
                        <td>{{ $item->plate_number }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ \Carbon\Carbon::parse($item->registration)->format('d-m-Y') }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ \Carbon\Carbon::parse($item->exp)->format('d-m-Y') }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->busType->name ?? '' }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->location->name ?? '' }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ !empty($item->current_location_obj) ? $item->current_location_obj->name : '' }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ \App\Models\BusDriver::STATUS[$item->work_status] ?? '' }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ ($item->status) ? "Available" : "Not Available" }}</td>

                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('bus.edit', $item) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('bus.destroy', $item) }}" class="d-inline" onsubmit="return confirm('{{ __('Confirm delete bus?') }}')">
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
            {!! $buses->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
