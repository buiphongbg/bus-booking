<div class="bus-seat-layout view">
    @foreach($layout_config['levels'] as $level)
        @if(!empty($layout_config['upper_rows']))
            <h4>{{ $level['title'] }}</h4>
        @endif
        <div class="level-wrapper">
            @if(!empty($level['back_seats']))
                <div class="back-seats-wrapper">
                    @for($back_seat = 1; $back_seat <= $level['back_seats']; $back_seat++)
                        @php
                            $id = $level['id'] . $back_seat;
                        @endphp
                        @include('booking.seat_item', compact('layout_config', 'booked_seats', 'id'))
                    @endfor
                </div>
            @endif
            <div class="columns-wrapper @if(!empty($level['back_seats'])) has-back-seat @endif">
                @for($row = 1; $row <= $level['rows']; $row++)
                    <div class="cells-wrapper">
                        @for($column = 1; $column <= $layout_config['columns']; $column++)
                            @php
                                $id = $level['id'] . $row . $column;
                                $belowId = $level['id'] . ($row + 1) . $column;
                            @endphp
                            @include('booking.seat_item', compact('layout_config', 'booked_seats', 'id', 'belowId'))
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
    @endforeach
</div>
