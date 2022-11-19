@extends('layouts.master')
@section('title', 'Bus Assignment')
@section('content')
<div id="page-content">
    <!-- Navigation info -->
    <ul id="nav-info" class="clearfix">
        <li><a href="/"><i class="fa fa-home"></i></a></li>
        <li class="active"><a href="">{{ __('Bus Assignment') }}</a></li>
    </ul>
    <div id="bus-assignment-app">
        <form method="GET" action="{{ route('booking.bus_assign') }}">
            <div class="row">
                <div class="col-md-2 form-group">
                    @php
                        $fromLocationId = request('from_id', \Illuminate\Support\Facades\Auth::user()->location->id);
                    @endphp
                    <label class="control-label">From:</label>
                    <select id="from-select-chosen" name="from_id" class="form-control can-check-price-input" required>
                        <option value="0">{{ __('Chọn nơi đi') }}</option>
                        @foreach($fromLocations as $fromLocation)
                            <option value="{{ $fromLocation->id }}"
                                    @if($fromLocation->id == $fromLocationId) selected @endif>{{ $fromLocation->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 form-group">
                    <label class="control-label">To</label>
                    <select id="to-select-chosen" name="to_id" class="form-control can-check-price-input" data-value="{{ request('to_id') }}" required>
                        <option value="0">{{ __('Chọn nơi đến') }}</option>
                    </select>
                </div>
                <div class="col-md-2 form-group">
                    <label class="control-label">Chọn ngày đi</label>
                    <input type="text" name="pickup_date" class="form-control can-check-price-input" value="{{ date('d-m-Y') }}" readonly>
                </div>
                <div class="col-md-2 form-group">
                    <label class="control-label">&nbsp;</label>
                    <div class="text-left">
                        <button class="btn btn-success" id="load_bus_listing">Load</button>
                    </div>
                </div>
            </div>
        </form>
        <hr>
        <template v-if="busOrders">
            <div class="row bus-assign-item" style="margin: 20px;" v-for="busOrder in busOrders">
                <input type="hidden" name="bus_order_id" :value="busOrder.id"/>
                <div class="col-lg-2 col-md-3">
                    <div class="bus-order-item" data-code="@{{ busOrder.code }}">
                        <div class="bus-icon">
                            <span class="index">@{{ busOrder.bus_type.name + ' ' + busOrder.bus_index }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-10 col-md-9">
                    <strong>@{{ busOrder.title }}</strong>
                    <br>
                    <div class="row">
                        <div class="col-md-3">
                            <span>{{ __('Chọn tài xế 01') }}:</span><br>
                            <select class="form-control" name="bus_driver_1" required
                                    @change="handleSelectDriver"
                                    v-if="!busOrder.disabled"
                            >
                                <option value="">Select Bus Driver 01</option>
                                <template v-for="driver in drivers">
                                    <option v-if="driver.work_status === 'free' || driver.bus_order === (busOrder.id + 'bus_driver_1')"
                                            :value="driver.id"
                                            :selected="busOrder.bus_assign && driver.id == busOrder.bus_assign.bus_driver_id_01"
                                    >@{{ driver.name }}</option>
                                </template>
                            </select>
                            <select class="form-control" disabled v-if="busOrder.disabled">
                                <option value="">@{{ busOrder.bus_assign.bus_driver01.name }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <span>{{ __('Chọn tài xế 02 (optional)') }}:</span><br>
                            <select class="form-control" name="bus_driver_2"
                                    @change="handleSelectDriver"
                                    v-if="!busOrder.disabled">
                                <option value="">Select Bus Driver 02</option>
                                <template v-for="driver in drivers">
                                    <option v-if="driver.work_status === 'free' || driver.bus_order === (busOrder.id + 'bus_driver_2')"
                                            :value="driver.id"
                                            :selected="busOrder.bus_assign && driver.id == busOrder.bus_assign.bus_driver_id_02"
                                    >@{{ driver.name }}</option>
                                </template>
                            </select>
                            <select class="form-control" disabled v-if="busOrder.disabled">
                                <option value="">@{{ busOrder.bus_assign.bus_driver02.name }}</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <span>{{ __('Chọn bus') }}:</span><br>
                            <select class="form-control" name="bus_id" required
                                    @change="handleSelectBus"
                                    v-if="!busOrder.disabled"
                            >
                                <option value="">Select Bus</option>
                                <template v-for="bus in buses">
                                    <option v-if="bus.work_status === 'free' || bus.bus_order === (busOrder.id + 'bus_id')"
                                            :value="bus.id"
                                            :selected="busOrder.bus_assign && bus.id == busOrder.bus_assign.bus_id"
                                    >@{{ bus.plate_number }}</option>
                                </template>
                            </select>
                            <select class="form-control" disabled v-if="busOrder.disabled">
                                <option value="">@{{ busOrder.bus_assign.bus.plate_number }}</option>
                            </select>
                        </div>
                        <div class="col-md-3" style="margin-top: 20px;">
                            <button type="button" class="btn btn-primary"
                                    v-if="!busOrder.bus_assign"
                                    v-on:click="busConfirm($event)">{{ __('Xác nhận') }}</button>
                            <template v-if="busOrder.bus_assign">
                                <template v-if="busOrder.bus_assign.status === 'started'">
                                    <span>@{{ countdown[busOrder.id] }}</span>
                                    <button type="button" class="btn btn-danger ml-10"
                                        v-on:click="resetStartedBus(busOrder.bus_assign.id, $event)">{{ __('Reset') }}</button>
                                </template>
                                <template v-else-if="busOrder.bus_assign.status === 'completed'">
                                    <span>Completed</span>
                                </template>
                                <template v-else>
                                    <button type="button" class="btn btn-warning"
                                            v-on:click="cancelAssign(busOrder.bus_assign.id, $event)">{{ __('Thay đổi') }}</button>
                                    <button type="button" class="btn btn-success ml-10"
                                            v-on:click="busStart(busOrder.bus_assign.id, $event)">{{ __('Khởi hành') }}</button>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>
@stop

@push('scripts')
    <script>
        const DRIVERS = JSON.parse(atob('{{ base64_encode(json_encode($listDriver)) }}'));
        const BUSES = JSON.parse(atob('{{ base64_encode(json_encode($listBuses)) }}'));
        const BUS_ORDERS = JSON.parse(atob('{{ base64_encode(json_encode($busOrders)) }}'));
        const TIMEZONE = '{{ $timeZone }}';
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('plugins/momentjs/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/momentjs/moment-timezone-with-data.min.js') }}"></script>
    <script src="{{ asset('js/bus_assignment.js?v=1.0.3') }}"></script>
@endpush
