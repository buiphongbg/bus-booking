@extends('layouts.master')
@section('title', 'Lock/Unlock Bus')
@section('content')
    <div id="page-lock-bus-management">
        <!-- Page Content -->
        <div id="page-content">
            <!-- Navigation info -->
            <ul id="nav-info" class="clearfix">
                <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
                <li class="active"><a href="">{{ __('Lock/Unlock Bus') }}</a></li>
            </ul>
            <!-- END Navigation info -->
            <div class="page-header page-header-top">
                <div class="text-right">

                </div>
            </div>
            <form method="get" class="form-filter">
                <div class="row">
                    <div class="col-md-2 form-group">
                        <label class="control-label">{{ __('Chọn ngày') }}</label>
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" name="start_date" class="form-control" v-model="startDate">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="control-label" for="from-select-chosen">Chọn nơi đi</label>
                        <select id="from-select-chosen" name="from_id" class="form-control" v-on:change="loadToLocations" v-model="fromLocationId">
                            <option value="0">{{ __('Chọn nơi đi') }}</option>
                            @foreach($from_locations as $from_location)
                                <option value="{{ $from_location->id }}">{{ $from_location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 form-group">
                        <label class="control-label" for="to-select-chosen">Chọn nơi đến</label>
                        <select id="to-select-chosen" name="to_id" class="form-control" v-model="toLocationId">
                            <option value="0">{{ __('Chọn nơi đến') }}</option>
                            <option v-for="location in toLocations" :value="location.id">@{{ location.name }}</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label class="control-label" for="hour-select-choosen">Chọn giờ đi</label>
                        <select id="hour-select-choosen" name="route_hour_id" class="form-control" v-model="routeHourId">
                            <option v-for="(route, time) in routeHours" :value="route">@{{ time }}</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="control-label">&nbsp;</label>
                        <div>
                            <button type="button" class="btn btn-primary" @click="getListBusOrder">{{ __('Load') }}</button>
                        </div>
                    </div>
                </div>
            </form>
            <table id="example-datatables" class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>{{ __('Xe số') }}</th>
                        <th>{{ __('Bus type') }}</th>
                        <th>{{ __('Route') }}</th>
                        <th width="100">{{ __('Lock') }}</th>
                        <th width="100">{{ __('Unlock') }}</th>
                        <th width="150"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="busOrder in listBusOrders" v-bind:data-lock-status="busOrder.locked">
                        <td>Xe số @{{ busOrder.index }}</td>
                        <td>@{{ busOrder.bus_type.name }}</td>
                        <td>@{{ busOrder.route.name }}</td>
                        <td><input type="radio" v-bind:name="'lock_bus_order[' + busOrder.booking_code + ']'" :checked="busOrder.locked" value="1" v-on:change="handleChangeOption(busOrder.booking_code)"></td>
                        <td><input type="radio" v-bind:name="'lock_bus_order[' + busOrder.booking_code + ']'" :checked="!busOrder.locked" value="0" v-on:change="handleChangeOption(busOrder.booking_code)"></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" @click="updateConfig(busOrder, $event)" v-if="changedItems.indexOf(busOrder.booking_code) > -1">Save</button>
                            <button type="button" class="btn btn-sm btn-warning" @click="cancelUpdateConfig(busOrder, $event)" v-if="changedItems.indexOf(busOrder.booking_code) > -1">Cancel</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop
@push('scripts')
    <script src="https://unpkg.com/vue@3"></script>
    <script src="https://unpkg.com/dayjs@1.8.21/dayjs.min.js"></script>
    <script src="https://unpkg.com/dayjs@1.8.21/plugin/customParseFormat.js"></script>
    <script src="{{ asset('js/lock-bus-order.js?v=1.0.1') }}"></script>
@endpush
