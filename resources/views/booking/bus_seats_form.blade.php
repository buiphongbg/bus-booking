<div class="row">
    <div class="col-md-8">
        <div class="bus-booking-info">
            <div class="row">
                <div class="col-md-2">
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
                <div class="col-md-2">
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
            <h3>Xe {{ $bus_order->bus_index }} ({{ $bus_order->route->from_location->name ?? '' }} - {{ $bus_order->route->to_location->name ?? '' }})</h3>
            <input type="hidden" name="bus_order_code" value="{{ $bus_order->code }}">
            <div class="bus-seat-layout view">
                @foreach($layout_config['levels'] as $level)
                    <h4>{{ $level['title'] }}</h4>
                    <div class="level-wrapper">
                        @if(!empty($layout_config['back_seats']))
                            <div class="back-seats-wrapper">
                                @for($back_seat = 1; $back_seat <= $layout_config['back_seats']; $back_seat++)
                                    @php($id = $level['id'] . $back_seat)
                                    @php($seat_id = $layout_config['seat_ids'][$id] ?? '')
                                    @php($cell_type = !empty($layout_config['cells_type'][$id]) ? $layout_config['cells_type'][$id] : '')
                                    <div class="cell-item {{ $cell_type }} seat-item" data-id="{{ $seat_id }}">
                                        {{ $seat_id }}
                                    </div>
                                @endfor
                            </div>
                        @endif
                        <div class="columns-wrapper">
                            @for($row = 1; $row <= $level['rows']; $row++)
                                <div class="cells-wrapper">
                                    @for($column = 1; $column <= $layout_config['columns']; $column++)
                                        @php($id = $level['id'] . $row . $column)
                                        @include('booking.seat_item', compact('layout_config', 'booked_seats', 'id'))
                                    @endfor
                                </div>
                            @endfor
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="text-center mt-10 hidden confirm-booking-items">
            <button class="btn btn-primary waves-effect waves-light" type="button" data-toggle="modal" data-target="#modal-confirm-booking">Xác nhận đặt chỗ</button>
        </div>
        <div class="text-center mt-10 hidden confirm-payment">
            <button class="btn btn-primary waves-effect waves-light" type="button" data-toggle="modal" data-target="#modal-confirm-payment">Xác nhận thanh toán</button>
        </div>
    </div>
    <div class="col-md-4">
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

