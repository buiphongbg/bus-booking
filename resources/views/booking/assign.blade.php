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
            <div class="col-md-2">From: {{ $from->name. ' - '. $from->code }}</div>
            <div class="col-md-2">To: 
                <select class="form-control" id="listToId">
                    @foreach($listTo as $key => $toItem)
                        <option value="{{ $key }}">{{ $toItem }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">Hour To Start:
                <select class="form-control" id="listHourId">
                    @foreach($listHour as $key2 => $hourItem)
                        <option value="{{ $key2 }}">{{ $hourItem }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><button>Load</button></div>
        </div>
    </div>

    <div class="container">
        
    </div>

    
            @if(!empty($listBuses))
                @foreach($listBuses as $key => $bus_order)
                <div class="row">
                    <div class="col-lg-2 col-md-3">
                        <div class="bus-order-item" data-code="{{ $bus_order->code }}">
                            <img src="{{ asset('/img/bus-logo.png') }}" height="70px"/>
                            <span class="index">{{ $bus_order->id }}</span>

                        </div>
                    </div>
                    <div class="col-lg-10 col-md-9">
                        <div id="bus-layout">
                            {{ $bus_order->code }} - {{ $bus_order->quantity }}
                        </div>
                    </div>
                </div>
                @endforeach
            @endif
        
        
    </div>

</div>
@stop