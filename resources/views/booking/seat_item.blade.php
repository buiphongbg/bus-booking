@php
    $cell_type = !empty($layout_config['cells_type'][$id]) ? $layout_config['cells_type'][$id] : '';
    $seat_id = $layout_config['seat_ids'][$id] ?? '';
    $order_detail = !empty($booked_seats) ? $booked_seats->where('seat_id', $seat_id)->first() : null;
    if (!empty($belowId) && !empty($layout_config['seat_ids'][$belowId])) {
        $below_order_detail = !empty($booked_seats) ? $booked_seats->where('seat_id', $layout_config['seat_ids'][$belowId])->first() : null;
    }
    $class = $cell_type . ' seat-item';
    if (!empty($order_detail)) {
        $class .= ' ' . $order_detail->seat_status;
        if ($order_detail->is_owner && $order_detail->seat_status == 'hold') {
            $class .= ' booked-item';
        }
    } else {
        $class .= ' available';
    }
    if (!empty($below_order_detail) && !empty($order_detail) && $below_order_detail->seat_status == 'complete' && $order_detail->seat_status == $below_order_detail->seat_status) {
        $class .= ' same-status-below';
    }
    switch ($cell_type) {
        case 'non-seat':
            $class = 'seat-item disabled non-seat';
            break;
        case 'aisle':
            $class = 'aisle';
            break;
    }
@endphp
<div class="cell-item {{ $class ?? '' }}"
     data-id="{{ $seat_id }}"
     data-below-id="{{ $belowId ?? '' }}"
     data-status="{{ $order_detail->seat_status ?? '' }}"
     @if(!empty($order_detail))
         data-book-id="{{ $order_detail->id ?? '' }}"
     @endif
>
    @if($cell_type == 'non-seat')
        <svg>
            <line x1="0" y1="100%" x2="100%" y2="0" />
            <line x1="0" y1="0" x2="100%" y2="100%" />
        </svg>
    @elseif($cell_type != 'aisle')
        <div class="seat-index">{{ $seat_id }}</div>
        <div class="seat-info">
            @if(!empty($order_detail))
                @if(!empty($order_detail->customer_book))
                    <span>{{ $order_detail->customer_book->customer->name }}</span>
                    <span>{{ $order_detail->customer_book->customer->phone }} ({{ $order_detail->short_status_text }})</span>
                    <span>{{ __('Note:') }}&nbsp;
                                    <span class="booked-seat-note"
                                          data-id="{{ $order_detail->id }}"
                                          contenteditable="true">{{ !empty($order_detail->note) ? $order_detail->note : $order_detail->customer_book->note }}</span>
                                </span>
                @endif
                @if($order_detail->canConfirm())
                    <input type="hidden" name="book_ids[]" value="{{ $order_detail->id }}"/>
                @endif
            @endif
        </div>
        <div class="clearfix"></div>
    @endif
</div>
