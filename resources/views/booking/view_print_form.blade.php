@extends('layouts.master')
@section('title', 'View/Print Bus Form')
@push('styles')
    <style>
        .bus-booking-items .complete {
            background-color: {{ $seat_colors['booked'] ?? '#fff' }};
            color: #fff;
        }
        .bus-booking-items .confirm {
            background-color: {{ $seat_colors['reserved'] ?? '#fff' }};
            color: #fff
        }
    </style>
@endpush
@section('content')
    @inject('routeService', 'App\Services\RouteService')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">View/Print Bus Form</a></li>
        </ul>
        <!-- END Navigation info -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if($error)
            <div class="alert alert-danger">
                {{ $error }}
            </div>
        @endif
        <!-- Text Inputs -->
        <form action="" method="get" class="form-horizontal form-box" id="filter-booking-form">
            @csrf
            <input type="hidden" name="agent_code"/>
            <h4 class="form-box-header">View/Print Bus Form</h4>
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn nơi đi</label>
                    <div class="col-md-2">
                        @php($fromLocationId = request('from_id', $user->location->id))
                        <select id="from-select-chosen" name="from_id" class="form-control can-check-price-input" required>
                            <option value="0">{{ __('Chọn nơi đi') }}</option>
                            @foreach($from_locations as $from_location)
                                <option value="{{ $from_location->id }}"
                                @if($from_location->id == $fromLocationId) selected @endif>{{ $from_location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn nơi đến</label>
                    <div class="col-md-2">
                        <select id="to-select-chosen" name="to_id" class="form-control can-check-price-input" data-value="{{ request('to_id') }}" required>
                            <option value="0">{{ __('Chọn nơi đến') }}</option>
                        </select>
                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn ngày đi</label>
                    <div class="col-md-2">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="khoihanh-input-datepicker2" name="pickup_date" class="form-control can-check-price-input" value="{{ request('pickup_date') }}" required>
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <label class="control-label col-md-1" for="example-input-timepicker">Chọn giờ đi</label>
                    <div class="col-md-2">
                        <select id="hour-select-choosen" name="route_hour_id" class="form-control can-check-price-input" data-value="{{ request('route_hour_id') }}" required>
                        </select>
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-1">
                        <input type="submit" class="btn btn-success" value="{{ __('Xem') }}">
                    </div>
                </div>
            </div>
        </form>
        <div class="mt-10 mb-10">
            <table class="table table-bordered">
                <tbody>
                    @if(!empty($bus_orders))
                        @foreach($bus_orders as $bus_order)
                            <tr>
                                <td>
                                    <a href="#" class="btn btn-sm btn-default btn-toggle-booking-info" data-code="{{ $bus_order->code }}">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </td>
                                <td><strong>{{ $bus_order->bus_type->name }}</strong></td>
                                <td>{{ 'Xe ' . $bus_order->bus_index }}</td>
                                <td colspan="4">
                                    <strong>{{ __('Đã bán:') }} {{ $bus_order->booked_seats }}</strong>
                                    &nbsp;&nbsp;&nbsp;&nbsp;
                                    <strong>{{ __('Giữ chỗ:') }} {{ $bus_order->reserved_seats }}</strong>
                                </td>
                                <td colspan="2"><strong>{{ __('Còn trống:') }} <span class="text-danger">{{ $bus_order->remaining_seats }}</span></strong></td>
                                <td><a href="{{ route('booking.print_bus_order', $bus_order->id) }}" target="_blank" class="btn btn-sm btn-default">{{ __('In danh sách') }}</a></td>
                                <td><a href="{{ route('booking.print_bus_layout', $bus_order->bus_type_id) }}" target="_blank" class="btn btn-sm btn-default">{{ __('In form trống') }}</a></td>
                            </tr>
                            @if(!empty($bus_order->available_order_details) && $bus_order->available_order_details->count() > 0 && !empty($seats_layout[$bus_order->bus_type_id]))
                                @php($booked_seats = $bus_order->available_order_details->groupBy('seat_id'))
                                @foreach($seats_layout[$bus_order->bus_type_id] as $floor_index => $floor_info)
                                    <tr class="bus-booking-items hidden booking-items-{{ $bus_order->code }}">
                                        <td></td>
                                        <td></td>
                                        <td colspan="7">
                                            <strong>{{ $floor_info['floor_index'] == 'up' ? __('Tầng trên') : __('Tầng dưới') }}</strong>
                                        </td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr class="bus-booking-items hidden booking-items-{{ $bus_order->code }}">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><strong>{{ __('Ghế') }} {{ $floor_index }}</strong></td>
                                        <td><strong>{{ __('Tên') }}</strong></td>
                                        <td><strong>{{ __('Số ĐT') }}</strong></td>
                                        <td><strong>{{ __('Chặng') }}</strong></td>
                                        <td><strong>{{ __('Ghi chú') }}</strong></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    @for($i = 1; $i <= $floor_info['total']; $i++)
                                        @php($seat_id = $floor_index . $i)
                                        @if(isset($booked_seats[$seat_id]))
                                            @foreach($booked_seats[$seat_id] as $index => $order_detail)
                                                <tr data-id="{{ $order_detail->id }}" class="bus-booking-items hidden booking-items-{{ $bus_order->code }}">
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td class="text-center {{ $order_detail->seat_status }}">{{ $index == 0 ? $i : '' }}</td>
                                                    <td>{{ $order_detail->customer_book->customer->name ?? '' }}</td>
                                                    <td>{{ $order_detail->customer_book->customer->phone ?? '' }}</td>
                                                    <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                    <td>{{ $order_detail->customer_book->note ?? '' }}</td>
                                                    <td>
                                                        @if($order_detail->seat_status == 'complete')
                                                            <a href="{{ route('booking.summary', ['booking_code' => $order_detail->customer_book->code]) }}" target="_blank" class="btn btn-sm btn-default">{{ __('In hóa đơn') }}</a>
                                                        @endif
                                                    </td>
                                                    <td></td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    @endfor
                                @endforeach
                            @endif
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@stop

@push('scripts')
    <script src="https://unpkg.com/dayjs@1.8.21/dayjs.min.js"></script>
    <script src="https://unpkg.com/dayjs@1.8.21/plugin/customParseFormat.js"></script>
    <script src="{{ asset('js/booking_view_form.js?v=1.0.0') }}"></script>
@endpush
