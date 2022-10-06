<div class="row">
    <div class="col-lg-2 col-md-3 list-bus-wrapper">
        @if(!empty($bus_orders))
            @foreach($bus_orders as $index => $bus_order)
                <div class="bus-order-item" data-code="{{ $bus_order->code }}" data-route-hour-id="{{ $order_route_hours[$bus_order->code] }}">
                    <img src="{{ asset('/img/bus-logo.png') }}" height="70px"/>
                    <span class="index">{{ $index + 1 }}</span>
                </div>
            @endforeach
        @endif
    </div>
    <div class="col-lg-10 col-md-9">
        <div id="bus-layout"></div>
    </div>
</div>
