<div class="order-item col-md-4">
    <input type="hidden" id="xe-order-id" value="{{ $xe_order->id }}">
    @foreach($seats_layout as $floor => $seat_layouts)
        @php $seat_index = $seat_layouts['total'] @endphp
        <h4>Tầng {{ $floor }}</h4>
        <div class="row">
            @foreach($seat_layouts['columns'] as $column)
                <div class="col-md-12">
                    @for($row = 1; $row <= $column[1]; $row++)
                        <div class="row">
                            @php
                                $wrapper = '<div>';
                                if ($column[0] == 3) {
                                    $wrapper = '<div class="col-md-4">';
                                }
                            @endphp
                            @for($seat = 1; $seat <= $column[0]; $seat++)
                                @if(in_array($seat_index, $seat_layouts['disable']))
                                    {!! $wrapper !!}
                                        <div class="seat-item">Disabled</div>
                                    </div>
                                @else
                                    {!! $wrapper !!}
                                        <div class="seat-item" data-id="]{{ $floor . $seat_index }}"
                                             data-status="{{ $xe_order->booking_seats_info[$floor . $seat_index]['seat_status'] ?? '' }}"
                                             data-book-id="{{ $xe_order->booking_seats_info[$floor . $seat_index]['id'] ?? '' }}"
                                        >
                                            @if(!empty($xe_order->booking_seats_info[$floor . $seat_index]) && $xe_order->booking_seats_info[$floor . $seat_index]['seat_status'] != 'complete')
                                                <input type="hidden" name="book_ids[]" value="{{ $xe_order->booking_seats_info[$floor . $seat_index]['id'] }}"/>
                                            @endif
                                            {{ $seat_index }}
                                        </div>
                                    </div>
                                @endif
                                @php $seat_index-- @endphp
                            @endfor
                        </div>
                    @endfor
                </div>
            @endforeach
        </div>
    @endforeach
    <h4>Tầng trên B</h4>
    <div class="row">
        <div class="col-md-12">
            @for($index = 1; $index <= 6; $index++)
                @php $seatIndex = 7 - $index; @endphp
                <div class="row">
                    @for($col = 0; $col < 3; $col++)
                        @php $seatIndex = 3 * (7 - $index) - $col; @endphp
                        <div class="col-md-4">
                            <div class="seat-item" data-id="B{{ $seatIndex }}"
                                 data-status="{{ $xe_order->booking_seats_info['B' . $seatIndex]['seat_status'] ?? '' }}"
                                 data-book-id="{{ $xe_order->booking_seats_info['B' . $seatIndex]['id'] ?? '' }}"
                            >
                                @if(!empty($xe_order->booking_seats_info['B' . $seatIndex]) && $xe_order->booking_seats_info['B' . $seatIndex]['seat_status'] != 'complete')
                                    <input type="hidden" name="book_ids[]" value="{{ $xe_order->booking_seats_info['B' . $seatIndex]['id'] }}"/>
                                @endif
                                {{ $seatIndex }}
                            </div>
                        </div>
                    @endfor
                </div>
            @endfor
        </div>
    </div>
    <h4>Tầng dưới A</h4>
    <div class="row">
        <div class="col-md-12">
            @for($index = 1; $index <= 6; $index++)
                <div class="row">
                    @for($col = 0; $col < 3; $col++)
                        @php $seatIndex = 3 * (7 - $index) - $col; @endphp
                        <div class="col-md-4">
                            <div class="seat-item" data-id="A{{ $seatIndex }}"
                                 data-status="{{ $xe_order->booking_seats_info['A' . $seatIndex]['seat_status'] ?? '' }}"
                                 data-book-id="{{ $xe_order->booking_seats_info['A' . $seatIndex]['id'] ?? '' }}"
                            >
                                @if(!empty($xe_order->booking_seats_info['A' . $seatIndex]) && $xe_order->booking_seats_info['A' . $seatIndex]['seat_status'] != 'complete')
                                    <input type="hidden" name="book_ids[]" value="{{ $xe_order->booking_seats_info['A' . $seatIndex]['id'] }}"/>
                                @endif
                                {{ $seatIndex }}
                            </div>
                        </div>
                    @endfor
                </div>
            @endfor
        </div>
    </div>
</div>
