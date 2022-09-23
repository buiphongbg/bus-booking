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
            <h3>Xe ({{ $bus_order->route->from_location->name ?? '' }} - {{ $bus_order->route->to_location->name ?? '' }})</h3>
            <input type="hidden" name="bus_order_code" value="{{ $bus_order->code }}">
            @foreach($seats_layout as $floor => $seat_layouts)
                @php $seat_index = $seat_layouts['total'] @endphp
                <h4>Tầng {{ $seat_layouts['floor_index'] == 'up' ? ' trên ' : ' dưới ' }} {{ $floor }}</h4>
                <div class="row">
                    @foreach($seat_layouts['columns'] as $column)
                        <div class="col-md-12">
                            @for($row = 1; $row <= $column[1]; $row++)
                                <div class="row">
                                    @if($column[0] == 3)
                                        @php $wrapper = '<div class="col-md-4 col-sm-4">'; $end_wrapper = '</div>'; @endphp
                                    @else
                                        @php $wrapper = ''; $end_wrapper = '' @endphp
                                        <div class="col-md-12">
                                            <div class="flex-row-seats">
                                                @endif
                                                @for($seat = 1; $seat <= $column[0]; $seat++)
                                                    @php
                                                        $order_detail = $booked_seats->where('seat_id', $floor . $seat_index)->first();
                                                    @endphp
                                                    @if(in_array($seat_index, $seat_layouts['disable']))
                                                        {!! $wrapper !!}
                                                        <div class="seat-item disabled">
                                                            <svg>
                                                                <line x1="0" y1="100%" x2="100%" y2="0" />
                                                                <line x1="0" y1="0" x2="100%" y2="100%" />
                                                            </svg>
                                                        </div>
                                                        {!! $end_wrapper !!}
                                                    @else
                                                        {!! $wrapper !!}
                                                        @php
                                                            $cssClass = 'available';
                                                            if (!empty($order_detail)) {
                                                                $cssClass = $order_detail->seat_status;
                                                                if ($order_detail->is_owner && $order_detail->seat_status == 'hold') {
                                                                    $cssClass .= ' booked-item';
                                                                }
                                                            }
                                                        @endphp
                                                        <div class="seat-item {{ $cssClass }}" data-id="{{ $floor . $seat_index }}"
                                                             data-status="{{ $order_detail->seat_status ?? '' }}"
                                                             @if(!empty($order_detail))
                                                             data-book-id="{{ $order_detail->id ?? '' }}"
                                                            @endif
                                                        >
                                                            <div class="seat-index">{{ $seat_index }}</div>
                                                            @if(!empty($order_detail))
                                                                <div class="seat-info">
                                                                    @if(!empty($order_detail->customer_book))
                                                                        <span>{{ $order_detail->customer_book->customer->name }}</span>
                                                                        <span>{{ $order_detail->customer_book->customer->phone }}</span>
                                                                        <span>{{ __('Note:') }}&nbsp;
                                                                            <span class="booked-seat-note"
                                                                                  data-id="{{ $order_detail->id }}"
                                                                                  contenteditable="true">{{ $order_detail->note }}</span>
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                                @if($order_detail->canConfirm())
                                                                    <input type="hidden" name="book_ids[]" value="{{ $order_detail->id }}"/>
                                                                @endif
                                                            @endif
                                                            <div class="clearfix"></div>
                                                        </div>
                                                        {!! $end_wrapper !!}
                                                    @endif
                                                    @php $seat_index-- @endphp
                                                @endfor
                                                @if($column[0] != 3)
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    @endforeach
                </div>
            @endforeach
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

