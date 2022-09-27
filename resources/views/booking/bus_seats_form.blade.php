<div class="row">
    <div class="col-md-8">
        <div class="bus-booking-info">
            <div class="row">
                <div class="col-md-3">
                    <span class="date">{{ __('Ngày:') }}</span>
                    <strong id="bus-order-start-date" class="bus-order-info date-value"></strong>
                </div>
                <div class="col-md-5">
                    <span class="route">{{ __('Tuyến:') }}</span>
                    <strong id="bus-order-route" class="bus-order-info route-value"></strong>
                </div>
                <div class="col-md-3">
                    <span class="start-time">{{ __('Khởi hành:') }}</span>
                    <strong id="bus-order-start-time" class="bus-order-info start-time-value"></strong>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <span class="booked-text">{{ __('Đã bán:') }}</span>
                    <strong id="bus-order-seat-complete" class="bus-order-info booked-seat"></strong>
                </div>

                <div class="col-md-5">
                    <span class="reserved-text">{{ __('Giữ chỗ:') }}</span>
                    <strong id="bus-order-seat-confirm" class="bus-order-info mr-10 reserved-seat"></strong>
                    <span class="free-text">{{ __('Còn trống:') }}</span>
                    <strong id="bus-order-seat-remaining" class="bus-order-info free-seat"></strong>
                </div>
            </div>
        </div>
        <div class="order-item" id="booking-order-{{ $bus_order->code }}" data-midpoint-count="{{ $bus_order->route->midpoint_count }}" data-create-id="{{ $agent_id }}">
            <a href="javascript:printBookingForm()" class="pull-right hide-print fs-20"><i class="fa fa-print"></i> {{ __('Print Form') }}</a>
            <h3>Xe {{ $bus_order->bus_index }} ({{ $bus_order->route->from_location->name ?? '' }} - {{ $bus_order->route->to_location->name ?? '' }})</h3>
            <input type="hidden" name="bus_order_code" value="{{ $bus_order->code }}">
            @include('booking.seats_layout', compact('layout_config', 'booked_seats'))
        </div>
        <div class="text-center mt-10 hidden confirm-booking-items">
            <button class="btn btn-primary waves-effect waves-light" type="button" data-toggle="modal" data-target="#modal-confirm-booking">Xác nhận đặt chỗ</button>
        </div>
        <div class="text-center mt-10 hidden confirm-payment">
            <button class="btn btn-primary waves-effect waves-light" type="button" data-toggle="modal" data-target="#modal-confirm-payment">Xác nhận thanh toán</button>
        </div>
    </div>
    <div class="col-md-4 hide-print">
        <table class="list-booked-seats-info table table-bordered">
            <thead>
                <tr>
                    <th>{{ __('Seat #') }}</th>
                    <th>{{ __('Route taken') }}</th>
                    <th class="booked">{{ __('Booked') }}</th>
                    <th class="reserved">{{ __('Reserved') }}</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
</div>

