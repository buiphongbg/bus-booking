@extends('layouts.master')

@section('content')
<div id="page-content">
    <!-- Navigation info -->
    <ul id="nav-info" class="clearfix">
        <li><a href="/"><i class="fa fa-home"></i></a></li>
        <li class="active"><a href="">Assign Bus Management</a></li>
    </ul>

    <div class="jumbotron">
        <div class="row">
            <form method="GET" action="{{ route('booking.assign') }}">
                <div class="col-md-2">From:<br> {{ $from->name. ' - '. $from->code }}</div>
                <input type="hidden" name="fromLocation" value="{{ $from->id }}" id="fromLocation" />
                <div class="col-md-2">To:<br> 
                    <select class="form-control" id="listToId" name="toLocation">
                        @foreach($listTo as $key => $toItem)
                            <option value="{{ $key }}">{{ $toItem }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">Hour To Start:<br>
                    <select class="form-control" id="listHourId" name="hour">
                        @foreach($listHour as $key2 => $hourItem)
                            <option value="{{ $hourItem }}">{{ $hourItem }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><br><button class="btn btn-success" id="load_bus_listing">Load</button></div>
            </form>
        </div>
    </div>

    <div class="container">
        
    </div>
            @if(!empty($busOrders))
                @foreach($busOrders as $key => $bus_order)
                    <div class="row" style="margin: 20px;">
                        <div class="col-lg-2 col-md-3">
                            <div class="bus-order-item" data-code="{{ $bus_order->code }}">
                                <img src="{{ asset('/img/bus-logo.png') }}" height="70px"/>
                                <span class="index">{{ $bus_order->id }}</span>

                            </div>
                        </div>
                        <div class="col-lg-10 col-md-9">
                            {{ $bus_order->code }} - {{ $bus_order->quantity.' (seats)' }} - {{ $bus_order->route->timer }}
                            <br>
                            <div class="row">
                                <div class="col-md-3">
                                    <span>Chon Tai Xe 01:</span><br>
                                    <select class="form-control" id="listDriverId01" name="bus_driver1">
                                        <option value="">Select Bus Driver 01</option>
                                        @foreach($listDriver as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <span>Chon Tai Xe 02 (optional):</span><br>
                                    <select class="form-control" id="listDriverId02" name="bus_driver2">
                                        {{-- 
                                        @foreach($listDriver as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                        @endforeach
                                        --}}
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <span>Chon Bus:</span><br>
                                    <select class="form-control" id="listBusId" name="bus_id">
                                        @foreach($listBuses as $bus)
                                            <option value="{{ $bus->id }}">{{ $bus->plate_number }}</option>
                                        @endforeach
                                    </select> 
                                </div>
                                <div class="col-md-3" style="margin-top: 20px;">

                                <button type="button" class="btn btn-primary" id="btn-confirm-{{ $bus_order->id }}"
                                        onclick="busConfirm('{{ $bus_order->id }}', 
                                                            '{{ $bus_order->route->timer }}', 
                                                            '{{ $bus_order->routeHour->hour }}', 
                                                            '{{ $bus_order->route->to_location->id }}' )">Xac Nhan</button>
                                &nbsp;&nbsp;
                                <button type="button" class="btn btn-primary" 
                                        id="btn-start-{{ $bus_order->id }}"
                                        onclick="busStart('{{ $bus_order->id }}')">Khoi Hanh</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                @endforeach
            @endif
        
    </div>

</div>
@stop

@push('scripts')
<script src="{{ asset('js/bus_assign_form.js?v=1.0.0') }}"></script>
@endpush