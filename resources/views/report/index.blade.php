@extends('layouts.master')
@section('title', 'Report')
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
        <form method="get">
            @csrf
            <div class="row">
                <div class="col-md-2 form-group">
                    <label class="control-label">{{ __('Chọn ngày') }}</label>
                    <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                        <input type="text" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">{{ __('Tuyến') }}</label>
                    <input type="hidden" name="route_id" id="select-route-id" style="width: 100%" placeholder=""/>
                </div>
                <div class="col-md-2">
                    <label class="control-label" for="example-input-timepicker">Chọn giờ đi</label>
                    <select id="hour-select-choosen" name="route_hour_id" class="form-control" data-value="{{ request('route_hour_id') }}" required>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="control-label" for="example-input-timepicker">Loại xe</label>
                    <select id="hour-select-choosen" name="bus_type_id" class="form-control" data-value="{{ request('bus_type_id') }}" required>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="control-label" for="example-input-timepicker">Chọn xe</label>
                    <select id="hour-select-choosen" name="bus_order" class="form-control" data-value="{{ request('bus_order') }}" required>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="control-label" for="example-input-timepicker">Chọn NV</label>
                    <select id="hour-select-choosen" name="agent_id" class="form-control" data-value="{{ request('agent_id') }}" required>
                    </select>
                </div>
                <div class="col-md-1">
                    <label class="control-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
                    </div>
                </div>
            </div>
        </form>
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
                    <th>{{ __('Total-Bus') }}</th>
                    <th>{{ __('Total-Hr') }}</th>
                    <th>{{ __('Total-Route') }}</th>
                    <th>{{ __('Tổng tiền') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td colspan="10"></td>
                    <td>
                        {{ number_format($list_bus_orders->sum(function ($items) {
                                return $items->sum(function ($items) {
                                    return $items->sum(function ($item) {
                                        return $item->order_details->where('seat_status', 'complete')->sum('price');
                                    });
                                });
                            }))
                        }}
                    </td>
                </tr>
                @foreach($list_bus_orders as $route_id => $group_bus_orders)
                    @php($route = $group_bus_orders->first()->first()->route)
                    <tr>
                        <td></td>
                        <td colspan="9">{{ $route->name }}</td>
                        <td>
                            {{ number_format($group_bus_orders->sum(function ($items) {
                                    return $items->sum(function ($item) {
                                        return $item->order_details->where('seat_status', 'complete')->sum('price');
                                    });
                                }))
                            }}
                        </td>
                        <td></td>
                    </tr>
                    @foreach($group_bus_orders as $time => $bus_orders)
                        <tr>
                            <td></td>
                            <td></td>
                            <td>{{ $time }}</td>
                            <td colspan="6"></td>
                            <td>
                                {{ number_format($bus_orders->sum(function ($item) {
                                        return $item->order_details->where('seat_status', 'complete')->sum('price');
                                }))
                                }}
                            </td>
                            <td></td>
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
                                <td>{{ $bus_order->remaining_seats }}</td>
                                <td>
                                    {{ number_format($bus_order->order_details->where('seat_status', 'complete')->sum('price')) }}
                                </td>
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
        </div>
    </div>
@stop
