
@extends('layouts.master')

@section('content')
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
                    <input type="text" class="form-control" name="start_date">
                </div>
                <div class="col-md-3">
                    <label class="control-label">{{ __('Tuyến') }}</label>
                    <input type="text" class="form-control" name="route_id" value="{{ request('route_id') }}">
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
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>{{ __('Tuyến') }}</th>
                    <th>{{ __('Ngày K/H') }}</th>
                    <th>{{ __('Giờ K/H') }}</th>
                    <th>{{ __('Tên khách hàng') }}</th>
                    <th>{{ __('Số phone') }}</th>
                    <th>{{ __('Số ghế') }}</th>
                    <th>{{ __('Tình trạng') }}</th>
                    <th>{{ __('Xe số') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($order_details as $index => $order_detail)
                    @php($index = (request('page', 1) - 1) * $page_size + ($index +1))
                    <tr>
                        <td>{{ $index }}</td>
                        <td>{{ $order_detail->route->name ?? '' }}</td>
                        <td>{{ $order_detail->bus_order->date_to_start }}</td>
                        <td>{{ $order_detail->time_to_start }}</td>
                        <td>{{ $order_detail->customer_book->customer->name ?? '' }}</td>
                        <td>{{ $order_detail->customer_book->customer->phone ?? '' }}</td>
                        <td>{{ $order_detail->seat_id }}</td>
                        <td>{{ $order_detail->seat_status }}</td>
                        <td></td>
                        <td class="text-center" width="150">
                            <div class="btn-group">
                                <a href="{{ route('booking_management.bus_orders.cancel', ['order_detail'  => $order_detail]) }}" data-id="{{ $order_detail->id }}" data-toggle="tooltip" title="Cancel" class="btn btn-xs btn-danger btn-cancel-booking">{{ __('Hủy chỗ') }}</a>
                                @if($order_detail->seat_status != 'complete')
                                    <a href="javascript:void()" data-toggle="tooltip" title="Confirm" class="btn btn-xs btn-success btn-confirm-payment" data-id="{{ $order_detail->id }}">{{ __('Thanh toán') }}</a>
                                @endif
                            </div>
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
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <form class="form-cancel-booking">
                        <input type="hidden" name="bus_order_detail_id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Mã nhân viên (<b style="color:red">*</b>)</label>
                                    <input type="text" class="form-control" name="agent_code" required/>
                                </div>
                                <div class="form-group">
                                    <label class="control-label">Lý do</label>
                                    <textarea class="form-control" id="note-textarea" rows="3" name="reason"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div><strong>Thông tin đặt chỗ:</strong></div>
                                <div>Tuyến xe: <span class="route-name"></span></div>
                                <div>Số ghế: <span class="seat-id"></span></div>
                                <div>Giá vé: <span class="price"></span></div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger waves-effect waves-light" onclick="confirmCancelBooking()">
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
                    <h5 class="modal-title mt-0" id="myModalLabel">{{ __('Hủy đặt chỗ') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <form class="form-payment-booking">
                        <input type="hidden" name="bus_order_detail_id">
                        <div class="row">
                            <div class="col-md-12">
                                <strong>Thông tin đặt chỗ:</strong>
                            </div>
                            <div class="col-md-4">Tuyến xe:</div>
                            <div class="route-name col-md-8"></div>
                            <div class="col-md-4">Số ghế:</div>
                            <div class="seat-id col-md-8"></div>
                            <div class="col-md-4">Giá vé:</div>
                            <div class="price col-md-8"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">{{ __('Phương thức thanh toán') }}</label>
                                    <div>
                                        <label class="radio-inline" for="radio-payment-method-none">
                                            <input type="radio" name="payment_method" value="" id="radio-payment-method-none"/>
                                            {{ __('Chưa thanh toán') }}
                                        </label>
                                        <label class="radio-inline" for="radio-payment-method-none">
                                            <input type="radio" name="payment_method" value="cash" id="radio-payment-method-cash"/>
                                            {{ __('Tiền mặt') }}
                                        </label>
                                        <label class="radio-inline" for="radio-payment-method-none">
                                            <input type="radio" name="payment_method" value="transfer" id="radio-payment-method-transfer"/>
                                            {{ __('Chuyển khoản') }}
                                        </label>
                                        <label class="radio-inline" for="radio-payment-method-none">
                                            <input type="radio" name="payment_method" value="agency" id="radio-payment-method-agency"/>
                                            {{ __('Thu đại lý') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger waves-effect waves-light" onclick="confirmPaymentBooking()">
                        {{ __('Xác nhận thanh toán') }}
                    </button>
                    <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">{{ __('Đóng') }}</button>
                </div>
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script src="{{ asset('js/booking-management.js?v=1.0.1') }}"></script>
@endpush
