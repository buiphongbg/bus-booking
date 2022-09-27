@extends('layouts.master')
@section('title', 'Bus Type Draw')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Bus type draw') }}</a></li>
        </ul>

        <div class="page-header page-header-top">
            <div class="text-right">

            </div>
        </div>
        <div id="build-bus-layout">
            <div class="row bus-seat-layout" :class="{view: preview}">
                <div class="col-md-8">
                    <template v-for="(level) in levels">
                        <div v-if="upperRows > 0">@{{ level.title }}</div>
                        <div class="level-wrapper">
                            <div v-if="level.back_seats > 0" class="back-seats-wrapper">
                                <div class="cell-item" v-for="backSeat in level.back_seats"
                                     v-bind:data-id="level.id + backSeat"
                                     v-bind:data-index="selectedCells.indexOf( level.id + backSeat)"
                                     :class="{
                                        selected: selectedCells.indexOf(level.id + backSeat) >= 0,
                                        'non-seat': cellsType[level.id + backSeat] === 'non-seat',
                                        'aisle': cellsType[level.id + backSeat] === 'aisle'
                                    }"
                                     @click="selectCell($event)"
                                >
                                    <template v-if="preview || selectedAction !== 'seat_id'">@{{ seatIds[level.id + backSeat] }}</template>
                                    <svg v-if="cellsType[level.id + backSeat] === 'non-seat' && preview">
                                        <line x1="0" y1="100%" x2="100%" y2="0" />
                                        <line x1="0" y1="0" x2="100%" y2="100%" />
                                    </svg>
                                    <input type="text" v-model="seatIds[level.id + backSeat]" v-if="!cellsType[level.id + backSeat] && selectedAction === 'seat_id' && !preview"/>
                                </div>
                            </div>
                            <div class="columns-wrapper" :class="{'has-back-seat': level.back_seats > 0}">
                                <div class="cells-wrapper" v-for="row in level.rows">
                                    <div class="cell-item" v-for="column in columns"
                                         v-bind:data-id="level.id + row + '' + column"
                                         v-bind:data-index="selectedCells.indexOf(level.id + row + '' + column)"
                                         :class="{
                                        selected: selectedCells.indexOf(level.id + row + '' + column) >= 0,
                                        'non-seat': cellsType[level.id + row + '' + column] === 'non-seat',
                                        'aisle': cellsType[level.id + row + '' + column] === 'aisle'
                                    }"
                                         @click="selectCell($event)"
                                    >
                                        <template v-if="preview || selectedAction !== 'seat_id'">@{{ seatIds[level.id + row + '' + column] }}</template>
                                        <svg v-if="cellsType[level.id + row + '' + column] === 'non-seat' && preview">
                                            <line x1="0" y1="100%" x2="100%" y2="0" />
                                            <line x1="0" y1="0" x2="100%" y2="100%" />
                                        </svg>
                                        <input type="text" v-model="seatIds[level.id + row + '' + column]" v-if="!cellsType[level.id + row + '' + column] && selectedAction === 'seat_id' && !preview"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="col-md-4">
                    <div class="form-horizontal">
                        <div class="form-group">
                            <label class="control-label col-md-5" for="bus-type-quantity">{{ __('Number of columns') }}</label>
                            <div class="col-md-7">
                                <input type="number" min="1" max="100" step="1" name="columns" class="form-control input-sm" v-model="columns">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5" for="bus-type-quantity">{{ __('Number of rows (upper level)') }}</label>
                            <div class="col-md-7">
                                <input type="number" min="1" max="100" step="1" name="upper_rows" class="form-control input-sm" v-model="upperRows">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5" for="bus-type-quantity">{{ __('Number of rows (lower level') }}</label>
                            <div class="col-md-7">
                                <input type="number" min="1" max="100" step="1" name="lower_rows" class="form-control input-sm" v-model="lowerRows">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5" for="bus-type-quantity">{{ __('Number of back seats (upper)') }} (*)</label>
                            <div class="col-md-7">
                                <input type="number" min="1" max="100" step="1" name="upper_back_seats" class="form-control input-sm" v-model="upperBackSeats">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5" for="bus-type-quantity">{{ __('Number of back seats (lower)') }} (*)</label>
                            <div class="col-md-7">
                                <input type="number" min="1" max="100" step="1" name="lower_back_seats" class="form-control input-sm" v-model="lowerBackSeats">
                            </div>
                        </div>
                    </div>
                    <div><label><input type="radio" name="action" value="aisle" v-model="selectedAction"/> Set aisle</label></div>
                    <div><label><input type="radio" name="action" value="non_seat" v-model="selectedAction"/> Set non-seat</label></div>
                    <div><label><input type="radio" name="action" value="seat_id" v-model="selectedAction"/> Set seats #</label></div>
                    <div>
                        <button type="button" class="btn btn-sm btn-primary" @click="applySelectedCells">{{ __('Done') }}</button>
                        <button type="button" class="btn btn-sm btn-warning" @click="removeSelectedCells">{{ __('Reset') }}</button>
                    </div>
                </div>
                <div class="col-md-8 text-center mt-10">
                    <button type="button" class="btn btn-warning" v-if="!preview" @click="previewBusLayout">{{ __('Preview') }}</button>
                    <button type="button" class="btn btn-warning" v-if="preview" @click="editBusLayout">{{ __('Edit') }}</button>
                    <button type="button" class="btn btn-primary ml-10" @click="buildBusLayout">{{ __('Save') }}</button>
                </div>
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script>
        const BUS_TYPE_ID = '{{ $bus_type->id }}';
        const LAYOUT_CONFIG = JSON.parse(atob('{{ base64_encode(json_encode($bus_type->layout_config ?? [])) }}'));
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/bus_layout.js?v=1.0.1') }}"></script>
@endpush
