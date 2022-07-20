
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Quản lý Hr + Chuyến') }}</a></li>
        </ul>
        <div id="route-hours-app">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th></th>
                        <th>{{ __('Tên tuyến') }}</th>
                        <th>{{ __('STT') }}</th>
                        <th>{{ __('Giờ khởi hành') }}</th>
                        <th>{{ __('Giờ đến') }}</th>
                        <th>{{ __('Số lượng xe') }}</th>
                        <th>{{ __('Loại xe') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @if(!empty($routes))
                    @foreach($routes as $route)
                        <tr>
                            <td><a href="#" class="btn btn-sm btn-default" @click="loadRouteHours({{ $route->id }})"><i class="fa fa-plus"/></a></td>
                            <td>{{ $route->name }}</td>
                            <td>
                                <input type="hidden" name="route_id" value="{{ $route->id }}"/>
                            </td>
                            <td>
                                <input class="form-control" name="hour">
                            </td>
                            <td></td>
                            <td>
                                <input class="form-control" name="quantity">
                            </td>
                            <td>
                                <select name="bus_type_id" class="form-control">
                                    @if(!empty($bus_types))
                                        @foreach($bus_types as $bus_type)
                                            <option value="{{ $bus_type->id }}">{{ $bus_type->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </td>
                            <td><a href="#" class="btn btn-sm btn-primary" @click="addRouteHour">Add</a></td>
                        </tr>
                        <tr v-for="routeHour in routeHours[{{ $route->id}}]">
                            <td></td>
                            <td>
                                <input type="hidden" name="id" :value="routeHour.id"/>
                            </td>
                            <td></td>
                            <td><input type="text" name="hour" class="form-control" :value="routeHour.hour" readonly/></td>
                            <td></td>
                            <td><input type="text" name="quantity" class="form-control" :value="routeHour.quantity" readonly/></td>
                            <td>
                                <select name="bus_type_id" class="form-control" readonly>
                                    @if(!empty($bus_types))
                                        @foreach($bus_types as $bus_type)
                                            <option value="{{ $bus_type->id }}">{{ $bus_type->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </td>
                            <td>
                                <template v-if="editingItems.includes(routeHour.id)">
                                    <a href="#" class="btn btn-sm btn-warning" @click="updateRouteHour(routeHour.id, $event)">
                                        Save
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger" @click="cancelEditRouteHour(routeHour.id, $event)">Cancel</a>
                                </template>
                                <template v-else>
                                    <a href="#" class="btn btn-sm btn-warning" @click="editRouteHour(routeHour.id, $event)">
                                        Edit
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                </template>

                            </td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
@stop

@push('scripts')
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/route-hours.js') }}"></script>
@endpush
