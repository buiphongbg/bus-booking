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
            <div class="col-md-2">From:<br> {{ $from->name. ' - '. $from->code }}</div>
            <input type="hidden" name="fromLocation" value="{{ $from->id }}" id="fromLocation" />
            <div class="col-md-2">To:<br> 
                <select class="form-control" id="listToId">
                    @foreach($listTo as $key => $toItem)
                        <option value="{{ $key }}">{{ $toItem }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">Hour To Start:<br>
                <select class="form-control" id="listHourId">
                    @foreach($listHour as $key2 => $hourItem)
                        <option value="{{ $hourItem }}">{{ $hourItem }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><br><button class="btn btn-success" id="load_bus_listing">Load</button></div>
        </div>
    </div>

    <div class="container">
        
    </div>

            {{-- 
            @if(!empty($busOrders))
                @foreach($busOrders as $key => $bus_order)
                <form method="POST" action="{{ route('booking.assign.confirm') }}">
                    @csrf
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
                                        @foreach($listDriver as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <span>Chon Tai Xe 02 (optional):</span><br>
                                    <select class="form-control" id="listDriverId02" name="bus_driver2">
                                        @foreach($listDriver as $driver)
                                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <span>Chon Bus:</span><br>
                                    <select class="form-control" id="listHourId" name="bus_id">
                                        @foreach($listBuses as $bus)
                                            <option value="{{ $bus->id }}">{{ $bus->plate_number }}</option>
                                        @endforeach
                                    </select> 
                                </div>
                                <div class="col-md-3" style="margin-top: 20px;">

                                <input type="hidden" name="bus_order_id" value="{{ $bus_order->id }}">
                                <input type="hidden" name="timer" value="{{ $bus_order->route->timer }}">
                                <input type="hidden" name="hour_start" value="{{ $bus_order->routeHour->hour }}">
                                <input type="hidden" name="last_location" value="{{ $bus_order->route->to_location->id }}">

                                <button type="submit" class="btn btn-primary">Xac Nhan</button>
                                &nbsp;&nbsp;
                                <button type="button" class="btn btn-primary">Khoi Hanh</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <hr>
                @endforeach
            @endif
            --}}
        
    </div>

</div>
@stop

@push('scripts')
<script src="{{ asset('js/bus_assign_form.js?v=1.0.0') }}"></script>
@endpush