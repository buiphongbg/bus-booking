<div class="order-item col-md-4">
    <input type="hidden" id="xe-order-id" value="{{ $xe_order->id }}">
    <h4>Tầng trên B</h4>
    <div class="row">
        <div class="col-md-12">
            <div class="flex-row-seats">
                @for($index = 19; $index <= 23; $index++)
                    <div class="seat-item" data-id="B{{ $index }}"
                         data-status="{{ $xe_order->booking_seats_info['B' . $index]['seat_status'] ?? '' }}"
                         data-book-id="{{ $xe_order->booking_seats_info['B' . $index]['id'] ?? '' }}"
                    >
                        @if(!empty($xe_order->booking_seats_info['B' . $index]) && $xe_order->booking_seats_info['B' . $index]['seat_status'] != 'complete')
                            <input type="hidden" name="book_ids[]" value="{{ $xe_order->booking_seats_info['B' . $index]['id'] }}"/>
                        @endif
                        {{ $index }}
                    </div>
                @endfor
            </div>
        </div>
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
