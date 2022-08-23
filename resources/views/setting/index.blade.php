@extends('layouts.master')
@section('title', 'Setting')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Setting</a></li>
        </ul>
        <form action="{{ route('settings.update') }}" method="post" class="form-horizontal form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Settings') }}</h4>
            <div class="form-box-content">
                <div class="form-group">
                    <label class="control-label col-md-2" for="time-zone-input">{{ __('Time Zone') }}</label>
                    <div class="col-md-3">
                        @php($currentTimeZone = $settings['time_zone'] ?? config('app.timezone'))
                        <select name="time_zone" class="form-control input-sm select2">
                            @foreach($timezones as $timezone)
                                <option value="{{ $timezone }}" @if($currentTimeZone == $timezone) selected @endif>{{ $timezone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="hold-seat-timeout-input">{{ __('Seat Selected Time-out') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="0" step="1" id="hold-seat-timeout-input" name="hold_seat_timeout" class="form-control input-sm" value="{{ $settings['hold_seat_timeout'] ?? '' }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="free-booked-count-input">{{ __('Discount (Free ticket)') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="0" step="1" id="free-booked-count-input" name="free_booked_count" class="form-control input-sm" value="{{ $settings['free_booked_count'] ?? '' }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Seat color-code') }}</label>
                    <div class="col-md-3">
                        <div class="input-group input-colorpicker color seat-color" data-color="{{ $settings['seat_color']['free'] ?? '#ffffff' }}">
                            <input type="text" name="seat_color[free]" class="form-control" value="{{ $settings['seat_color']['free'] ?? '#ffffff' }}">
                            <span class="input-group-addon"><i style="background-color: {{ $settings['seat_color']['free'] ?? '#ffffff' }}">Free</i></span>
                        </div>
                        <div class="input-group input-colorpicker color seat-color" data-color="{{ $settings['seat_color']['selected'] ?? '#b5b5b5' }}">
                            <input type="text" name="seat_color[selected]" class="form-control" value="{{ $settings['seat_color']['selected'] ?? '#b5b5b5' }}">
                            <span class="input-group-addon"><i style="background-color: {{ $settings['seat_color']['selected'] ?? '#b5b5b5' }}">Selected</i></span>
                        </div>
                        <div class="input-group input-colorpicker color seat-color" data-color="{{ $settings['seat_color']['reserved'] ?? '#fac02a' }}">
                            <input type="text" name="seat_color[reserved]" class="form-control" value="{{ $settings['seat_color']['reserved'] ?? '#fac02a' }}">
                            <span class="input-group-addon"><i style="background-color: {{ $settings['seat_color']['reserved'] ?? '#fac02a' }}">Reserved</i></span>
                        </div>
                        <div class="input-group input-colorpicker color seat-color" data-color="{{ $settings['seat_color']['booked'] ?? '#0ba311' }}">
                            <input type="text" name="seat_color[booked]" class="form-control" value="{{ $settings['seat_color']['booked'] ?? '#0ba311' }}">
                            <span class="input-group-addon"><i style="background-color: {{ $settings['seat_color']['booked'] ?? '#0ba311' }}">Booked</i></span>
                        </div>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-sm btn-primary">{{ __('Lưu thiết lập') }}</button>
                </div>
            </div>
        </form>
    </div>
@stop
