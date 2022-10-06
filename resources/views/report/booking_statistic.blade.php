@inject('routeService', 'App\Services\RouteService')
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>{{ __('Tuyến') }}</th>
            <th>{{ __('Giờ K/H') }}</th>
            <th>{{ __('Loại xe') }}</th>
            <th>{{ __('Xe số') }}</th>
            <th>{{ __('Đã bán') }}</th>
            <th>{{ __('Giữ chỗ') }}</th>
            <th>{{ __('Còn trống') }}</th>
        </tr>
    </thead>
    <tbody>
        @if(!empty($busOrders))
            @foreach($busOrders as $busOrder)
                <tr>
                    <td>{{ $busOrder->route ? $routeService->getRouteName($busOrder->route) : '' }}</td>
                    <td>{{ $busOrder->routeHour->hour ?? '' }}</td>
                    <td>{{ $busOrder->bus_type->name ?? '' }}</td>
                    <td>{{ $busOrder->bus_index }}</td>
                    <td>{{ $busOrder->booked_seats }}</td>
                    <td>{{ $busOrder->reserved_seats }}</td>
                    <td>{{ $busOrder->remaining_seats }}</td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>
