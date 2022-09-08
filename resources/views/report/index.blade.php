@extends('layouts.master')
@section('title', 'Report')
@section('content')
    @inject('routeService', 'App\Services\RouteService')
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
        <form method="get" class="form-filter-report">
            @csrf
            <div class="row">
                <div class="col-md-2 form-group">
                    <label class="control-label">{{ __('Chọn ngày') }}</label>
                    <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                        <input type="text" name="start_date" class="form-control" value="{{ request('start_date') }}" required>
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="control-label">{{ __('Tuyến') }}</label>
                    <input type="hidden" name="route_id" id="select-route-id" style="width: 100%" placeholder="{{ $currentRoute }}" value="{{ request('route_id') }}"/>
                </div>
                <div class="col-md-1">
                    <label class="control-label">Chọn giờ đi</label>
                    <select id="hour-select-choosen" name="route_hour_id" class="form-control" data-value="{{ request('route_hour_id') }}">
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="control-label">Loại xe</label>
                    <select name="bus_type_id" class="form-control" data-value="{{ request('bus_type_id') }}">
                        <option value="">{{ __('All') }}</option>
                        @foreach($busTypes as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="control-label">Chọn xe</label>
                    <select name="bus_order_id" class="form-control" data-value="{{ request('bus_order_id') }}">

                    </select>
                </div>
                <div class="col-md-2">
                    <label class="control-label">Chọn NV</label>
                    <select name="agent_id" class="form-control" data-value="{{ request('agent_id') }}">
                        <option value="">{{ __('Toàn bộ') }}</option>
                        @foreach($agents as $id => $name)
                            <option value="{{ $id }}">{{ $name }}</option>
                        @endforeach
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
                    <th>{{ __('Route') }}</th>
                    <th>{{ __('Hour') }}</th>
                    <th>{{ __('Bus Type') }}</th>
                    <th>{{ __('Bus Number') }}</th>
                    <th class="bg-light-green">{{ __('Booked') }}</th>
                    <th class="bg-light-green">{{ __('Reserved') }}</th>
                    <th class="bg-light-green">{{ __('Available') }}</th>
                    @if(empty(request('agent_id')))
                        <th class="bg-light-green">{{ __('Booked Seat') }}</th>
                        <th>{{ __('Actual Route') }}</th>
                        <th>{{ __('Sold By') }}</th>
                        <th class="bg-light-warning">{{ __('Total-Seat') }}</th>
                    @endif
                    <th class="bg-light-warning">{{ __('Total-Bus') }}</th>
                    <th class="bg-light-warning">{{ __('Total-Hr') }}</th>
                    <th class="bg-light-warning">{{ __('Total-Route') }}</th>
                    <th class="bg-light-blue">{{ __('Tổng tiền') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td colspan="{{ !empty(request('agent_id')) ? 10 : 14 }}"></td>
                    <td class="text-right">
                        {{ !empty($reportData) ? number_format($reportData->sum(function ($items) {
                                return $items->sum(function ($items) {
                                    return $items->sum(function ($orderDetails) {
                                        return $orderDetails->where('seat_status', 'complete')->sum('price');
                                    });
                                });
                            })) : 0
                        }}
                    </td>
                </tr>
                @if(!empty($reportData))
                    @foreach($reportData as $routeId => $groupBusOrders)
                        @php($route = $groupBusOrders->first()->first()->first()->bus_order->route)
                        <tr>
                            <td></td>
                            <td colspan="{{ !empty(request('agent_id')) ? 9 : 13 }}"><strong>{{ $route->name }}</strong></td>
                            <td class="text-right">
                                {{ number_format($groupBusOrders->sum(function ($items) {
                                        return $items->sum(function ($orderDetails) {
                                            return $orderDetails->where('seat_status', 'complete')->sum('price');
                                        });
                                    }))
                                }}
                            </td>
                            <td></td>
                        </tr>
                        @foreach($groupBusOrders as $time => $busOrders)
                            <tr>
                                <td></td>
                                <td></td>
                                <td><strong>{{ date('d/m/Y H:i', $time) }}</strong></td>
                                <td colspan="{{ !empty(request('agent_id')) ? 6 : 10 }}" class="bg-light-blue"></td>
                                <td class="text-right bg-light-blue">
                                    {{ number_format($busOrders->sum(function ($orderDetails) {
                                            return $orderDetails->where('seat_status', 'complete')->sum('price');
                                    }))
                                    }}
                                </td>
                                <td></td>
                                <td></td>
                            </tr>
                            @foreach($busOrders as $busOrderId => $orderDetails)
                                @if(empty(request('agent_id')))
                                    @php($busOrder = $orderDetails->first()->bus_order)
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>{{ $busOrder->bus_type->name ?? '' }}</td>
                                        <td class="text-center">{{ $busOrder->bus_index }}</td>
                                        <td class="text-center">{{ $busOrder->booked_seats }}</td>
                                        <td class="text-center">{{ $busOrder->reserved_seats }}</td>
                                        <td class="text-center">{{ $busOrder->remaining_seats }}</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right">
                                            {{ number_format($orderDetails->where('seat_status', 'complete')->sum('price')) }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    @foreach($orderDetails as $index => $orderDetail)
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td>{{ $orderDetail->seat_id }}</td>
                                            <td>{{ $routeService->getRouteName($orderDetail->route) }}</td>
                                            <td>{{ $orderDetail->create_agent->name ?? '' }}</td>
                                            <td>{{ $orderDetail->seat_status == 'complete' ? number_format($orderDetail->price) : 0 }}</td>
                                            <td class="text-right"></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    @endforeach
                                @else
                                    @php($busOrder = $orderDetails->first()->bus_order)
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>{{ $busOrder->bus_type->name ?? '' }}</td>
                                        <td class="text-center">{{ $busOrder->bus_index }}</td>
                                        <td class="text-center">{{ $busOrder->booked_seats }}</td>
                                        <td class="text-center">{{ $busOrder->reserved_seats }}</td>
                                        <td class="text-center">{{ $busOrder->remaining_seats }}</td>
                                        <td class="text-right">
                                            {{ number_format($orderDetails->where('seat_status', 'complete')->sum('price')) }}
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endif
                            @endforeach
                        @endforeach
                    @endforeach
                @endif
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
        </div>
    </div>
@stop
@push('scripts')
    <script src="{{ asset('js/report.js?v=1.0.1') }}"></script>
@endpush
