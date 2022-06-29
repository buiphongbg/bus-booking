<div class="col-md-4">
    <h4>Tầng trên B</h4>
    <div class="row">
        <div class="col-md-12">
            <div class="flex-row-seats">
                @for($index = 19; $index <= 23; $index++)
                    <div class="seat-item" data-id="B-{{ $index }}">
                        {{ $index }}
                    </div>
                @endfor
            </div>
        </div>
        <div class="col-md-12">
            @for($index = 1; $index <= 6; $index++)
                @php $seatIndex = 7 - $index; @endphp
                <div class="row">
                    <div class="col-md-4">
                        <div class="seat-item" data-id="B-{{ 3 * $seatIndex }}">
                            {{ 3 * $seatIndex }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="seat-item" data-id="B-{{ (3 * $seatIndex) - 1 }}">
                            {{ (3 * $seatIndex) - 1 }}
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="seat-item" data-id="B-{{ (3 * $seatIndex) - 2 }}">
                            {{ (3 * $seatIndex) - 2 }}
                        </div>
                    </div>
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
