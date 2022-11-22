@extends('layouts.master')
@section('title', 'Booking Management')
@section('content')
    @inject('bookingService', 'App\Services\BookingService')
    @inject('routeService', 'App\Services\RouteService')
    <div id="page-booking-management">
        <!-- Page Content -->
        <div id="page-content">
            <!-- Navigation info -->
            <ul id="nav-info" class="clearfix">
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
                <li class="active"><a href="">{{ __('Quản lý đặt chỗ') }}</a></li>
            </ul>
            <!-- END Navigation info -->
            <div class="page-header page-header-top">
                <div class="text-right">
                    <a href="{{ route('booking.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Đặt chỗ') }}</a>
                </div>
            </div>
            <form method="get">
                @csrf
                <div class="row">
                    <div class="col-md-2 form-group">
                        <label class="control-label">{{ __('Chọn ngày') }}</label>
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" name="start_date" class="form-control can-check-price-input" value="{{ request('start_date') }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    {{--<div class="col-md-3">
                        <label class="control-label">{{ __('Tuyến') }}</label>
                        <input type="hidden" name="route_id" id="select-route-id" style="width: 100%" placeholder="{{ $current_route }}"/>
                    </div>--}}
                    <div class="col-md-2">
                        <label class="control-label">Chọn nơi đi</label>
                        <select id="from-select-chosen" name="from_id" class="form-control">
                            <option value="">{{ __('Chọn nơi đi') }}</option>
                            @foreach($from_locations as $from_location)
                                <option value="{{ $from_location->id }}"
                                        @if($from_location->id == request('from_id')) selected @endif>{{ $from_location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">Chọn nơi đến</label>
                        <select id="to-select-chosen" name="to_id" class="form-control" data-id="{{ request('to_id') }}">
                            <option value="">{{ __('Chọn nơi đến') }}</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="control-label">{{ __('Tên khách hàng') }}</label>
                        <input type="text" class="form-control" name="customer_name" value="{{ request('customer_name') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="control-label">{{ __('Phone') }}</label>
                        <input type="text" class="form-control" name="customer_phone" value="{{ request('customer_phone') }}">
                    </div>
                    <div class="col-md-1">
                        <label class="control-label">&nbsp;</label>
                        <div>
                            <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
                        </div>
                    </div>
                </div>
            </form>
            <div>
                <template v-if="selectedBookingIds.length > 0 && selectedStatus === 'confirm'">
                    <a href="javascript:void(0)" data-toggle="tooltip" title="Confirm" class="btn btn-xs btn-success"
                       @click="loadModalConfirmPaymentBooking"
                    >
                        {{ __('Thanh toán') }}
                    </a>
                </template>
            </div>
            <table id="example-datatables" class="table table-striped table-bordered table-hover">
                <thead>
                <tr>
                    <th></th>
                    <th>STT</th>
                    <th>{{ __('Tuyến') }}</th>
                    <th>{{ __('Ngày K/H') }}</th>
                    <th>{{ __('Giờ K/H') }}</th>
                    <th>{{ __('Tên khách hàng') }}</th>
                    <th>{{ __('Số phone') }}</th>
                    <th>{{ __('Số ghế') }}</th>
                    <th>{{ __('Tình trạng') }}</th>
                    <th>{{ __('Loại xe') }}</th>
                    <th>{{ __('Xe số') }}</th>
                    <th width="230"></th>
                </tr>
                </thead>
                <tbody>
                @foreach($order_details as $index => $order_detail)
                    @php($index = (request('page', 1) - 1) * $page_size + ($index +1))
                    @php($check_id = $order_detail->bus_order->booking_code . '-' . $order_detail->route_id . '-' . $order_detail->seat_status)
                    <tr>
                        <td>
                            <input type="checkbox" name="select_booking[]"
                                   value="{{ $order_detail->id }}"
                                   data-status="{{ $order_detail->seat_status }}"
                                   data-check-id="{{ $check_id }}"
                                   data-customer="{{ $order_detail->customer_book->customer_id }}"
                                   @click="selectBooking($event)"
                                   :disabled="(selectedCustomerId !== 0 && selectedCustomerId != '{{ $order_detail->customer_book->customer_id }}') ||
                                        (selectedCheckId !== '' && selectedCheckId != '{{ $check_id }}')"
                            />
                        </td>
                        <td>
                            {{ $index }}
                        </td>
                        <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                        <td>{{ \Carbon\Carbon::parse($order_detail->bus_order->date_to_start)->format('d-m-Y') }}</td>
                        <td>{{ $order_detail->time_to_start }}</td>
                        <td>{{ $order_detail->customer_book->customer->name ?? '' }}</td>
                        <td>{{ $order_detail->customer_book->customer->phone ?? '' }}</td>
                        <td>
                            <form method="post" action="{{ route('booking.quick_load_form') }}">
                                @csrf
                                <input type="hidden" name="agent_code">
                                <input type="hidden" name="booking_id" value="{{ $order_detail->id }}">
                            </form>
                            <a href="javascript:" data-url="{{ route('booking.create') }}" @click="loadBookingForm({{ $order_detail->id }}, $event)">{{ $order_detail->seat_id }}</a>
                        </td>
                        <td>{{ $order_detail->status_text . ($order_detail->price == 0 ? ' (Free)' : '')}}</td>
                        <td>{{ $order_detail->bus_order->bus_type->name ?? '' }}</td>
                        <td>{{ $order_detail->bus_order->bus_index }}</td>
                        <td class="text-left">
                            @if($bookingService->canChangeBookingDetail($order_detail))
                                <div class="btn-group">
                                    <a href="javascript:void(0)"
                                       data-id="{{ $order_detail->id }}" data-toggle="tooltip" title="Cancel"
                                       class="btn btn-xs btn-danger"
                                       @click="loadModalCancelBooking"
                                    >{{ __('Hủy chỗ') }}</a>
                                    @if($order_detail->seat_status != 'complete')
                                        <a href="javascript:void(0)" data-toggle="tooltip" title="Confirm" class="btn btn-xs btn-success"
                                           data-id="{{ $order_detail->id }}"
                                           @click="loadModalConfirmPaymentBooking"
                                        >{{ __('Thanh toán') }}</a>
                                    @endif
                                    <a href="javascript:void(0)" data-id="{{ $order_detail->id }}" data-toggle="tooltip" title="Change date"
                                       class="btn btn-xs btn-warning"
                                       @click="loadModalChangeDate"
                                    >{{ __('Đổi vé') }}</a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {!! $order_details->links() !!}
            </div>
        </div>
        <div id="modal-cancel-booking" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-cancel-booking" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">{{ __('Hủy đặt chỗ') }}</h5>
                    </div>
                    <div class="modal-body">
                        <form class="form-cancel-booking">
                            <input type="hidden" name="bus_order_detail_id" v-model="currentOrderDetail.id">
                            <input type="hidden" name="agent_code" :value="agentCode">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Lý do</label>
                                        <textarea class="form-control" id="note-textarea" rows="3" name="reason"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div><strong>Thông tin đặt chỗ:</strong></div>
                                    <div>Tuyến xe: <span class="route-name">@{{ currentOrderDetail.route_name }}</span></div>
                                    <div>Số ghế: <span class="seat-id">@{{ currentOrderDetail.seat_id }}</span></div>
                                    <div>Giá vé: <span class="price">@{{ currentOrderDetail.price }}</span></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="radio-inline" for="subtract-option">
                                        <input type="radio" id="subtract-option" name="refund_option" value="charge" v-model="cancelRefundType"> {{ __('Trừ phí hủy') }}
                                        <span class="cancel-fee" v-if="currentOrderDetail.cancel_fee > 0 && currentOrderDetail.cancel_fee < currentOrderDetail.price">(@{{ currentOrderDetail.cancel_fee }})</span>
                                    </label>
                                    <label class="radio-inline" for="no-refund-option">
                                        <input type="radio" id="no-refund-option" name="refund_option" value="no_refund" v-model="cancelRefundType"> {{ __('Không hoàn trả') }}
                                    </label>
                                    <label class="radio-inline" for="re-fund-option">
                                        <input type="radio" id="re-fund-option" name="refund_option" value="full" v-model="cancelRefundType"> {{ __('Hoàn trả đủ') }}
                                    </label>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger waves-effect waves-light" @click="confirmCancelBooking">
                            {{ __('Xác nhận hủy') }}
                        </button>
                        <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">{{ __('Đóng') }}</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="modal-confirm-payment-booking" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-confirm-payment-booking" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">{{ __('Xác nhận thanh toán đặt chỗ') }}</h5>
                    </div>
                    <div class="modal-body">
                        <form class="form-payment-booking">
                            <div class="row">
                                <div class="col-md-12">
                                    <strong>Thông tin đặt chỗ:</strong>
                                </div>
                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Tuyến xe') }}</th>
                                                <th>{{ __('Số ghế') }}</th>
                                                <th>{{ __('Giá vé') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="orderDetail in selectedOrderDetails">
                                                <td>@{{ orderDetail.route_name }}</td>
                                                <td>@{{ orderDetail.seat_id }}</td>
                                                <td>@{{ orderDetail.price }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-10">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"><strong>{{ __('Phương thức thanh toán') }}</strong></label>
                                        <div>
                                            <label class="radio-inline" for="radio-payment-method-cash">
                                                <input type="radio" name="payment_method" value="cash" id="radio-payment-method-cash" required/>
                                                {{ __('Tiền mặt') }}
                                            </label>
                                            <label class="radio-inline" for="radio-payment-method-transfer">
                                                <input type="radio" name="payment_method" value="transfer" id="radio-payment-method-transfer"/>
                                                {{ __('Chuyển khoản') }}
                                            </label>
                                            <label class="radio-inline" for="radio-payment-method-agency">
                                                <input type="radio" name="payment_method" value="agency" id="radio-payment-method-agency"/>
                                                {{ __('Thu đại lý') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label"><strong>{{ __('Ghi chú') }}</strong></label>
                                        <textarea name="note" class="form-control" rows="5"></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary waves-effect waves-light" @click="confirmPaymentBooking">
                            {{ __('Xác nhận thanh toán') }}
                        </button>
                        <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">{{ __('Đóng') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="modal-change-date-booking" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-change-date-booking" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">
                            {{ __('Đổi vé cho tuyến: ') }}
                            <span class="route-name">@{{ currentOrderDetail.route_name }}</span>
                            <span v-if="currentOrderDetail.is_holiday" class="text-danger ml-10 d-inline">Lưu ý! Không đổi ngày cho vé lễ</span>
                        </h5>
                    </div>
                    <div class="modal-body">
                        <form>
                            <input type="hidden" name="bus_order_detail_id" :value="currentOrderDetail.id">
                            <input type="hidden" name="route_id">
                            <input type="hidden" name="from_id" :value="currentOrderDetail.from_id">
                            <input type="hidden" name="to_id" :value="currentOrderDetail.to_id">
                            <input type="hidden" name="agent_code" :value="agentCode">
                            <div class="form-horizontal">
                                <div class="form-group">
                                    <label class="control-label col-md-2">{{ __('Chọn lại ngày') }}</label>
                                    <div class="col-md-3">
                                        <div class="input-group date booking-datepicker"
                                             data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                                             data-date-format="dd-mm-yyyy"
                                             data-date-min-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                                             data-end-date="{{ !empty($limit_date) ? format_date('d-m-Y', $limit_date) : '' }}"
                                             data-dates="{{ base64_encode(json_encode($holidays)) }}"
                                        >
                                            <input type="text" id="khoihanh-input-datepicker2" name="pickup_date" class="form-control"
                                                   @change="getListRouteHours"
                                                   :disabled="!currentOrderDetail.can_change"
                                            >
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                    <label class="control-label col-md-2">{{ __('Chọn lại giờ') }}</label>
                                    <div class="col-md-2">
                                        <select class="form-control" name="route_hour_id">
                                            <option v-for="(route, time) in routeHours" :value="route">@{{ time }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-sm btn-primary" @click="getListBusForChange" :disabled="!currentOrderDetail.can_change">{{ __('Kiểm tra') }}</button>
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-10">
                                <div class="col-md-12">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th>{{ __('Loại xe') }}</th>
                                            <th>{{ __('Xe số') }}</th>
                                            <th>{{ __('Số lượng ghế booked') }}</th>
                                            <th>{{ __('Số lượng ghế reserved') }}</th>
                                            <th>{{ __('Số lượng ghế trống') }}</th>
                                            <th></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="busOrder in listBusOrders">
                                                <td>@{{ busOrder.bus_type.name }}</td>
                                                <td>@{{ busOrder.bus_index }}</td>
                                                <td>@{{ busOrder.booked_seats }}</td>
                                                <td>@{{ busOrder.reserved_seats }}</td>
                                                <td>@{{ busOrder.bus_type.seat_quantity - (busOrder.booked_seats + busOrder.reserved_seats) }}</td>
                                                <td><button type="button" class="btn btn-sm btn-primary" @click="selectBusOrder(busOrder)">{{ __('Select') }}</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">{{ __('Đóng') }}</button>
                    </div>
                </div>
            </div>
        </div>
        <div id="modal-select-seat" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-select-seat" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">{{ __('Chọn ghế') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Loại xe') }}</th>
                                            <th>{{ __('Xe số') }}</th>
                                            <th>{{ __('Số ghế') }}</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="seatId in availableSeats">
                                            <td>@{{ selectedBusOrder.bus_type.name }}</td>
                                            <td>@{{ selectedBusOrder.bus_index }}</td>
                                            <td>@{{ seatId }}</td>
                                            <td><button type="button" class="btn btn-sm btn-primary" @click="confirmChangeDate(seatId, selectedBusOrder.code, selectedBusOrder.route_hour_id)">{{ __('Select') }}</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="modal-confirm-change-date" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-confirm-change-date" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">{{ __('Xác nhận đổi vé') }}</h5>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div>
                                    Seat <strong>@{{ currentOrderDetail.seat_id }}</strong> on <strong>@{{ currentOrderDetail.start_date }}</strong> at <strong>@{{ currentOrderDetail.time_to_start }}</strong>
                                    <span>→</span>
                                    Seat <strong class="change-to-seat-id">@{{ selectedSeatId }}</strong> on <strong class="change-to-date"></strong> at <strong class="change-to-hour">@{{ selectedHour }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">{{ __('Hủy chọn') }}</button>
                        <button type="button" class="btn btn-primary waves-effect" @click="submitChangeDate(selectedSeatId, selectedBusOrder.code, selectedBusOrder.route_hour_id)">{{ __('Xác nhận đổi') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script src="https://unpkg.com/vue@3"></script>
    <script src="https://unpkg.com/dayjs@1.8.21/dayjs.min.js"></script>
    <script src="https://unpkg.com/dayjs@1.8.21/plugin/customParseFormat.js"></script>
    <script src="{{ asset('js/booking-management.js?v=1.1.7') }}"></script>
@endpush
