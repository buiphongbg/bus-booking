@extends('layouts.master')
@section('title', 'Route hours')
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
                        <th></th>
                        <th>{{ __('Tên tuyến') }}</th>
                        <th>{{ __('STT') }}</th>
                        <th>{{ __('Giờ khởi hành') }}</th>
                        <th>{{ __('Số lượng xe') }}</th>
                        <th>{{ __('Loại xe') }}</th>
                        <th>{{ __('Ngày lễ') }}</th>
                        <th width="400">{{ __('Lặp định kỳ') }}</th>
                        <th>{{ __('Giá vé') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @if(!empty($routes))
                    @foreach($routes as $route)
                        <tr>
                            <td>
                                <a href="#" class="btn btn-sm btn-default" @click="toggleRouteHours({{ $route->id }})">
                                    <template v-if="expandedRoutes.indexOf({{ $route->id}}) == -1">
                                        <i class="fa fa-plus"/>
                                    </template>
                                    <template v-else>
                                        <i class="fa fa-minus"/>
                                    </template>
                                </a>
                            </td>
                            <td colspan="2"><strong>{{ $route->name }}</strong></td>
                            <td>
                                <input type="hidden" name="route_id" value="{{ $route->id }}"/>
                            </td>
                            <td>
                                <input class="form-control" name="hour" type="time">
                            </td>
                            <td>
                                <input class="form-control" name="quantity" type="text">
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
                            <td class="text-center">
                                <input name="is_holiday" type="checkbox" value="1">
                            </td>
                            <td>
                                <input type="hidden" name="recurrence_type" value="weekdays"/>
                                <select class="form-control select-select2" name="recurrence_value[]" multiple>
                                    @foreach($weekdays as $index => $weekday)
                                        <option value="{{ $index }}">{{ $weekday }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input class="form-control" name="price" type="text">
                            </td>
                            <td><a href="#" class="btn btn-sm btn-primary" @click="addRouteHour">Add</a></td>
                        </tr>
                        <template v-if="expandedRoutes.indexOf({{ $route->id}}) >= 0">
                            <tr v-for="routeHour in routeHours[{{ $route->id}}]">
                                <td></td>
                                <td>
                                    <input type="hidden" name="id" :value="routeHour.id"/>
                                </td>
                                <td></td>
                                <td></td>
                                <td><input type="time" name="hour" class="form-control" :value="routeHour.hour" readonly/></td>
                                <td><input type="text" name="quantity" class="form-control" :value="routeHour.quantity" readonly/></td>
                                <td>
                                    <select name="bus_type_id" class="form-control" disabled>
                                        @if(!empty($bus_types))
                                            @foreach($bus_types as $bus_type)
                                                <option value="{{ $bus_type->id }}" :selected="routeHour.bus_type_id == {{ $bus_type->id }}">{{ $bus_type->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" name="is_holiday" value="1" :checked="routeHour.is_holiday == 1" disabled/>
                                </td>
                                <td>
                                    <input type="hidden" name="recurrence_type" value="weekdays"/>
                                    <select class="form-control select-select2" name="recurrence_value[]" multiple disabled>
                                        @foreach($weekdays as $index => $weekday)
                                            <option value="{{ $index }}" :selected="routeHour.recurrence_value && routeHour.recurrence_value.indexOf('{{ $index }}') >= 0">{{ $weekday }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="price" :value="routeHour.price" class="form-control" readonly/>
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
                                        <a href="#" class="btn btn-sm btn-danger" @click="deleteRouteHour(routeHour.id, $event)">Delete</a>
                                    </template>

                                </td>
                            </tr>
                        </template>
                        @if(!empty($route->child_routes))
                            @foreach($route->child_routes as $child_route)
                                <tr>
                                    <td></td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-default" @click="toggleRouteHours({{ $child_route->id }})">
                                            <template v-if="expandedRoutes.indexOf({{ $child_route->id}}) == -1">
                                                <i class="fa fa-plus"/>
                                            </template>
                                            <template v-else>
                                                <i class="fa fa-minus"/>
                                            </template>
                                        </a>
                                    </td>
                                    <td>{{ $child_route->name }}</td>
                                    <td>
                                        <input type="hidden" name="route_id" value="{{ $child_route->id }}"/>
                                    </td>
                                    <td>
                                        <input class="form-control" name="hour" type="time">
                                    </td>
                                    <td>
                                        <input class="form-control" name="quantity" type="text">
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
                                    <td class="text-center">
                                        <input name="is_holiday" type="checkbox" value="1">
                                    </td>
                                    <td>
                                        <input type="hidden" name="recurrence_type" value="weekdays"/>
                                        <select class="form-control select-select2" name="recurrence_value[]" multiple>
                                            @foreach($weekdays as $index => $weekday)
                                                <option value="{{ $index }}">{{ $weekday }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input class="form-control" name="price" type="text">
                                    </td>
                                    <td><a href="#" class="btn btn-sm btn-primary" @click="addRouteHour">Add</a></td>
                                </tr>
                                <template v-if="expandedRoutes.indexOf({{ $child_route->id}}) >= 0">
                                    <tr v-for="routeHour in routeHours[{{ $child_route->id}}]">
                                        <td></td>
                                        <td></td>
                                        <td>
                                            <input type="hidden" name="id" :value="routeHour.id"/>
                                        </td>
                                        <td></td>
                                        <td><input type="time" name="hour" class="form-control" :value="routeHour.hour" readonly/></td>
                                        <td><input type="text" name="quantity" class="form-control" :value="routeHour.quantity" readonly/></td>
                                        <td>
                                            <select name="bus_type_id" class="form-control" disabled>
                                                @if(!empty($bus_types))
                                                    @foreach($bus_types as $bus_type)
                                                        <option value="{{ $bus_type->id }}" :selected="routeHour.bus_type_id == {{ $bus_type->id }}">{{ $bus_type->name }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" name="is_holiday" value="1" :checked="routeHour.is_holiday == 1" disabled/>
                                        </td>
                                        <td>
                                            <input type="hidden" name="recurrence_type" value="weekdays"/>
                                            <select class="form-control select-select2" name="recurrence_value[]" multiple disabled>
                                                @foreach($weekdays as $index => $weekday)
                                                    <option value="{{ $index }}" :selected="routeHour.recurrence_value && routeHour.recurrence_value.indexOf('{{ $index }}') >= 0">{{ $weekday }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="price" :value="routeHour.price" class="form-control" readonly/>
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
                                                <a href="#" class="btn btn-sm btn-danger" @click="deleteRouteHour(routeHour.id, $event)">Delete</a>
                                            </template>

                                        </td>
                                    </tr>
                                </template>
                            @endforeach
                        @endif
                    @endforeach
                @endif
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {!! $routes->links() !!}
            </div>
        </div>
    </div>
@stop

@push('scripts')
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/route-hours.js?v=1.0.4') }}"></script>
@endpush
