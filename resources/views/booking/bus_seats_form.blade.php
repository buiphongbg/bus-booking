<div class="row">
    <div class="col-md-8">
        <div class="order-item" id="booking-order-{{ $bus_order->id }}">
            <h3>Xe ({{ $bus_order->route->from_location->name ?? '' }} - {{ $bus_order->route->to_location->name ?? '' }})</h3>
            <input type="hidden" name="bus_order_id" value="{{ $bus_order->id }}">
            @foreach($seats_layout as $floor => $seat_layouts)
                @php $seat_index = $seat_layouts['total'] @endphp
                <h4>Tầng {{ $seat_layouts['floor_index'] == 'up' ? ' trên ' : ' dưới ' }} {{ $floor }}</h4>
                <div class="row">
                    @foreach($seat_layouts['columns'] as $column)
                        <div class="col-md-12">
                            @for($row = 1; $row <= $column[1]; $row++)
                                <div class="row">
                                    @if($column[0] == 3)
                                        @php $wrapper = '<div class="col-md-4">'; $end_wrapper = '</div>'; @endphp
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
                                                        <div class="seat-item available" data-id="{{ $floor . $seat_index }}"
                                                             data-status="{{ $order_detail->seat_status ?? '' }}"
                                                             @if(!empty($order_detail) && $order_detail->is_owner)
                                                             data-book-id="{{ $order_detail->id ?? '' }}"
                                                            @endif
                                                        >
                                                            @if(!empty($order_detail) && $order_detail->seat_status != 'complete')
                                                                <input type="hidden" name="book_ids[]" value="{{ $order_detail->id }}"/>
                                                            @endif
                                                            {{ $seat_index }}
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
    </div>
    <div class="col-md-4">

    </div>
</div>

