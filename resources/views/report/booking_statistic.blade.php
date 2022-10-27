@inject('routeService', 'App\Services\RouteService')
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th></th>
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
        @if(!empty($availableRoutes))
            @foreach($availableRoutes as $availableRoute)
                <tr>
                    <td>
                        @if(!empty($busOrders[$availableRoute['route_id']]))
                            <a href="#" class="btn btn-sm btn-default" onclick="toggleBusOrders({{ $availableRoute['route_id'] }}, this)">
                                <i class="fa fa-plus"/>
                            </a>
                        @endif
                    </td>
                    <td>{{ $availableRoute['route_name'] }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>{{ $availableRoute['booked_seats'] }}</td>
                    <td>{{ $availableRoute['reserved_seats'] }}</td>
                    <td></td>
                </tr>
                @if(!empty($busOrders[$availableRoute['route_id']]))
                    @foreach($busOrders[$availableRoute['route_id']] as $busOrder)
                        <tr class="bus-order-{{ $availableRoute['route_id'] }} hidden">
                            <td></td>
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
            @endforeach
        @endif
    </tbody>
</table>
