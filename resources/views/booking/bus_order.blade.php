@inject('routeService', 'App\Services\RouteService')
<style>
    * {
        -webkit-box-sizing: border-box;
        -moz-box-sizing: border-box;
        box-sizing: border-box;
    }
    .wrapper {
        width: 1130px;
        margin: 0 auto;
    }
    .row {
        margin-left: -15px;
        margin-right: -15px;
    }
    .row:after {
        content: '';
        display: block;
        clear: both;
    }
    .col-md-12, .col-md-4 {
        float: left;
        position: relative;
        min-height: 1px;
        padding-left: 15px;
        padding-right: 15px;
    }
    .col-md-12 {
        width: 100%;
    }
    .col-md-4 {
        width: 33.33333333%;
    }

    h4 {
        margin: 10px 0 5px;
    }
    .mb-10 {
        margin-bottom: 10px;
    }
    table {
        border: 1px solid #ddd;
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
    }
    table th, table td {
        border: 1px solid #ddd;
    }
    table thead th {
        font-weight: bold;
    }
    .separator-item {
        width: 100%;
        height: 20px;
        background: #ddd;
    }
    .text-center {
        text-align: center;
    }
    .fwb {
        font-weight: bold;
    }
    .bus-info span {
        display: inline-block;
    }
</style>
<div class="wrapper">
    <div class="bus-info">
        <div class="mb-10">
            <span style="width: 200px">Ngày: <span class="fwb">{{ format_date('d/m/Y', $bus_order->date_to_start) }}</span></span>
            <span style="width: 200px">Khởi hành: <span class="fwb">{{ date('H:i', $bus_order->start_time) }}</span></span>
            <span style="width: 300px">Tuyến: <span class="fwb">{{ $bus_order->route->name }}</span></span>
        </div>
        <div class="mb-10">
            <span style="width: 200px">TX:  </span>
            <span style="width: 200px">Biển số:  </span>
            <span style="width: 150px">Đã bán: <span class="fwb">{{ $bus_order->booked_seats }}</span></span>
            <span style="width: 150px">Giữ chỗ: <span class="fwb">{{ $bus_order->reserved_seats }}</span></span>
            <span style="width: 150px">Còn trống: <span class="fwb">{{ $bus_order->remaining_seats }}</span></span>
        </div>
    </div>
    @php
        $booked_seats = $bus_order->available_order_details->groupBy('seat_id');
        $layout_config = $bus_order->bus_type->layout_config;
        $i = 0;
    @endphp
    @foreach($layout_config['levels'] as $level)
        <div class="separator-item"></div>
        <table>
            <thead>
                <tr>
                    <th style="width: 100px">Ghế {{ $level['id'] }}</th>
                    <th style="width: 300px">Tên</th>
                    <th style="width: 150px">Số ĐT</th>
                    <th style="width: 300px">Code chặng</th>
                    <th>Ghi chú</th>
                </tr>
            </thead>
            <tbody>
            @if(!empty($level['back_seats']))
                <div class="back-seats-wrapper">
                @for($back_seat = 1; $back_seat <= $level['back_seats']; $back_seat++)
                    @php
                        $id = $level['id'] . $back_seat;
                        $seat_id = $layout_config['seat_ids'][$id] ?? '';
                    @endphp
                    @if(isset($booked_seats[$seat_id]))
                        @foreach($booked_seats[$seat_id] as $order_detail)
                            <tr>
                                <td class="text-center">{{ $seat_id }}</td>
                                <td>{{ $order_detail->customer_book->customer->name ?? '' }}</td>
                                <td>{{ $order_detail->customer_book->customer->phone ?? '' }}</td>
                                <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                <td>{{ $order_detail->customer_book->note ?? '' }}</td>
                            </tr>
                        @endforeach
                    @endif
                @endfor
            @endif
            @for($row = 1; $row <= $level['rows']; $row++)
                @for($column = 1; $column <= $layout_config['columns']; $column++)
                    @php
                        $id = $level['id'] . $row . $column;
                        $seat_id = $layout_config['seat_ids'][$id] ?? '';
                    @endphp
                    @if(isset($booked_seats[$seat_id]))
                        @foreach($booked_seats[$seat_id] as $order_detail)
                            <tr>
                                <td class="text-center">{{ $seat_id }}</td>
                                <td>{{ $order_detail->customer_book->customer->name ?? '' }}</td>
                                <td>{{ $order_detail->customer_book->customer->phone ?? '' }}</td>
                                <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                <td>{{ $order_detail->customer_book->note ?? '' }}</td>
                            </tr>
                        @endforeach
                    @endif
                @endfor
            @endfor
            </tbody>
        </table>
    @endforeach
</div>


