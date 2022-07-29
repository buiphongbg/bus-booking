
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Báo cáo tổng quan') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-6">
                    {{ __('Báo cáo tổng quan') }}
                </div>
                <div class="col-md-6 text-right">

                </div>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('Tuyến xe') }}</th>
                    <th>{{ __('Giờ khởi hành') }}</th>
                    <th>{{ __('Loại xe') }}</th>
                    <th>{{ __('Số xe') }}</th>
                    <th>{{ __('Số chỗ đã đặt') }}</th>
                    <th>{{ __('Số chỗ đã giữ') }}</th>
                    <th>{{ __('Số chỗ còn lại') }}</th>
                    <th>{{ __('Tổng tiền') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($list_bus_orders as $route_id => $group_bus_orders)
                    @php($route = $group_bus_orders->first()->first()->route)
                    <tr>
                        <td></td>
                        <td colspan="8">{{ $route->name }}</td>
                        <td></td>
                    </tr>
                    @foreach($group_bus_orders as $time => $bus_orders)
                        <tr>
                            <td></td>
                            <td></td>
                            <td>{{ $time }}</td>
                            <td colspan="6"></td>
                            <td></td>
                        </tr>
                        @foreach($bus_orders as $bus_order)
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>{{ $bus_order->bus_type->name ?? '' }}</td>
                                <td>{{ $bus_order->bus_index }}</td>
                                <td>{{ $bus_order->booked_seats }}</td>
                                <td>{{ $bus_order->reserved_seats }}</td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach
                    @endforeach
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
{{--            {!! $routes->links() !!}--}}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
