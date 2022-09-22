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
            <div class="row">
                <div class="col-md-8">
                    <template v-for="level in levels">
                        <div>Tầng @{{ level }}</div>
                        <div v-if="backSeats > 0" style="display: flex;">
                            <div style="flex: 1 1 0px; height: 30px; border: 1px solid #ddd" v-for="backSeat in backSeats"></div>
                        </div>
                        <table class="table table-bordered">
                            <tr v-for="row in rows">
                                <td class="cell-item"
                                    v-for="column in columns"
                                    v-bind:data-id="level + '' + row + '' + column"
                                    v-bind:data-index="selectedCells.indexOf(level + '' + row + '' + column)"
                                    :class="{
                                        selected: selectedCells.indexOf(level + '' + row + '' + column) >= 0,
                                        'non-seat': cellsType[level + '' + row + '' + column] === 'non-seat',
                                        'aisle': cellsType[level + '' + row + '' + column] === 'aisle'
                                    }"
                                    @click="selectCell($event)"
                                >@{{ seatIds[level + '' + row + '' + column] }}</td>
                            </tr>
                        </table>
                    </template>
                </div>
                <div class="col-md-4">
                    <div><label><input type="radio" name="action" value="aisle" v-model="selectedAction"/> Set aisle</label></div>
                    <div><label><input type="radio" name="action" value="non_seat" v-model="selectedAction"/> Set non-seat</label></div>
                    <div><label><input type="radio" name="action" value="seat_id" v-model="selectedAction"/> Set seats #</label></div>
                    <div>
                        <button type="button" class="btn btn-sm btn-primary" @click="applySelectedCells">{{ __('Done') }}</button>
                        <button type="button" class="btn btn-sm btn-warning" @click="removeSelectedCells">{{ __('Reset') }}</button>
                    </div>
                </div>
                <div class="col-md-8 text-center">
                    <button type="button" class="btn btn-primary" @click="buildBusLayout">{{ __('Build') }}</button>
                </div>
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script>
        const BUS_TYPE_ID = '{{ $bus_type->id }}';
        const LAYOUT_CONFIG = JSON.parse(atob('{{ base64_encode(json_encode($bus_type->layout_config)) }}'));
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/bus_layout.js?v=1.0.0') }}"></script>
@endpush
