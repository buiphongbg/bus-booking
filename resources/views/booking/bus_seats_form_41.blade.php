<div class="order-item col-md-4">
    <input type="hidden" id="xe-order-id" value="{{ $xe_order->id }}">
    <h4>Tầng trên B</h4>
    <div class="row">
        <div class="col-md-12">
            <div class="flex-row-seats">
                @for($index = 19; $index <= 23; $index++)
                    <div class="seat-item" data-id="B-{{ $index }}" data-status="">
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
                            <div class="seat-item" data-id="B-{{ $seatIndex }}" data-status="{{ $xe_order->booking_seats_info['B' . $seatIndex] ?? '' }}">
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
                @php $seatIndex = 7 - $index; @endphp
                <div class="row">
                    <div class="col-md-4">
                        <div class="seat-item" data-id="A-{{ 3 * $seatIndex }}">
                            {{ 3 * $seatIndex }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="seat-item" data-id="A-{{ (3 * $seatIndex) - 1 }}">
                            {{ (3 * $seatIndex) - 1 }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="seat-item" data-id="A-{{ (3 * $seatIndex) - 2 }}">
                            {{ (3 * $seatIndex) - 2 }}
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
