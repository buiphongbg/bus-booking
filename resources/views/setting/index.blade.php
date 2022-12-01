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
        <form action="{{ route('settings.update') }}" method="post" class="form-horizontal form-box" id="settings-form" enctype="multipart/form-data">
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
                    <label class="control-label col-md-2" for="hotline-input">{{ __('Hotline') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="hotline-input" name="hotline" class="form-control input-sm" value="{{ $settings['hotline'] ?? '' }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="logo-input">{{ __('Company logo') }}</label>
                    <div class="col-md-2">
                        <input type="file" id="logo-input" name="logo" class="form-control input-sm" accept="image/png, image/gif, image/jpeg"/>
                    </div>
                    <div class="col-md-7">
                        @if(!empty($settings['logo']))
                            <img src="{{ $settings['logo'] }}" height="70"/>
                        @endif
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="hold-seat-timeout-input">{{ __('Seat Selected Time-out (seconds)') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="0" step="1" id="hold-seat-timeout-input" name="hold_seat_timeout" class="form-control input-sm" value="{{ $settings['hold_seat_timeout'] ?? '' }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="hold-seat-timeout-input">{{ __('Allow Booking Time Extension') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="0" step="1" id="hold-seat-timeout-input" name="allow_booking_time_ext" class="form-control input-sm" value="{{ $settings['allow_booking_time_ext'] ?? '' }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="alert-email">{{ __('Email alert to') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="alert-email" name="alert_email" class="form-control input-sm" value="{{ $settings['alert_email'] ?? '' }}">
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
                    <label class="control-label col-md-2">{{ __('Policy') }}</label>
                    <div class="col-lg-7 col-md-10">
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        {{ __('Cancelation fee (normal):') }}
                                    </span>
                                    <input type="text" name="cancellation_fee_normal" class="form-control" value="{{ $settings['cancellation_fee_normal'] ?? '' }}"/>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        {{ __('Before') }}
                                    </span>
                                    <input type="number" class="form-control" name="cancellation_normal_before" value="{{ $settings['cancellation_normal_before'] ?? '' }}">
                                    <span class="input-group-addon">
                                        {{ __('day(s)') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        {{ __('Cancelation fee (holiday):') }}
                                    </span>
                                    <input type="text" class="form-control" name="cancellation_fee_holiday" value="{{ $settings['cancellation_fee_holiday'] ?? '' }}"/>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="input-group">
                                    <span class="input-group-addon">
                                        {{ __('Before') }}
                                    </span>
                                    <input type="number" class="form-control" name="cancellation_holiday_before" value="{{ $settings['cancellation_holiday_before'] ?? '' }}">
                                    <span class="input-group-addon">
                                        {{ __('day(s)') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Stop Earning Points') }}</label>
                    <div class="col-md-5">
                        <div class="row">
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <div class="radio">
                                    <label for="earning-point-enable">
                                        No <input type="radio" id="earning-point-enable" name="earning_point_stop" value="0" class="ml-15" v-model="stopEarningPoint">
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-2 col-md-3 col-sm-6">
                                <div class="radio pt-15">
                                    <label for="earning-point-disable">
                                        Yes <input type="radio" id="earning-point-disable" name="earning_point_stop" value="1" class="ml-10" v-model="stopEarningPoint">
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-7 col-sm-4">
                                <template v-if="stopEarningPoint == 1">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="stop-earning-from">{{ __('Starting on') }}</label>
                                        <div class="col-md-6">
                                            @php($stopDate = !empty($settings['stop_earning_point_from']) ? \Carbon\Carbon::parse($settings['stop_earning_point_from'])->format('d-m-Y') : \Carbon\Carbon::now()->format('d-m-Y'))
                                            <div class="input-group date input-datepicker"
                                                 data-date="{{ $stopDate }}"
                                                 data-date-format="dd-mm-yyyy"
                                                 data-date-min-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                                            >
                                                <input type="text" id="stop-earning-from" name="stop_earning_point_from" class="form-control" required value="{{ $stopDate }}">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Seat color-code') }}</label>
                    <div class="col-lg-3 col-md-4">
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
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Floating Banner') }}</label>
                    <div class="col-lg-6 col-sm-10">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="200">Background color</th>
                                    <th width="200">Text color</th>
                                    <th width="100">Text size</th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.backgroundColor">
                                            <input type="text" name="floating_banner[background_color]" class="form-control" :value="floatingBanner.backgroundColor">
                                            <span class="input-group-addon"><i :style="{'background-color': floatingBanner.backgroundColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.textColor">
                                            <input type="text" name="floating_banner[text_color]" class="form-control" :value="floatingBanner.textColor" @change="floatingBanner.textColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.textColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[text_font_size]" class="form-control" v-model="floatingBannerTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.textColor, fontSize: floatingBannerTextFontSize + 'px'}">Text</span></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.bookedTextColor">
                                            <input type="text" name="floating_banner[booked_text_color]" class="form-control" :value="floatingBanner.bookedTextColor" @change="floatingBanner.bookedTextColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.bookedTextColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[booked_text_font_size]" class="form-control" v-model="floatingBannerBookedTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.bookedTextColor, fontSize: floatingBannerBookedTextFontSize + 'px'}">20</span></td>
                                    <td>Đã bán</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.reservedTextColor">
                                            <input type="text" name="floating_banner[reserved_text_color]" class="form-control" :value="floatingBanner.reservedTextColor" @change="floatingBanner.reservedTextColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.reservedTextColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[reserved_text_font_size]" class="form-control" v-model="floatingBannerReservedTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.reservedTextColor, fontSize: floatingBannerReservedTextFontSize + 'px'}">12</span></td>
                                    <td>Giữ chỗ</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.freeTextColor">
                                            <input type="text" name="floating_banner[free_text_color]" class="form-control" :value="floatingBanner.freeTextColor" @change="floatingBanner.freeTextColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.freeTextColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[free_text_font_size]" class="form-control" v-model="floatingBannerFreeTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.freeTextColor, fontSize: floatingBannerFreeTextFontSize + 'px'}">2</span></td>
                                    <td>Còn trống</td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.routeTextColor">
                                            <input type="text" name="floating_banner[route_text_color]" class="form-control" :value="floatingBanner.routeTextColor" @change="floatingBanner.routeTextColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.routeTextColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[route_text_font_size]" class="form-control" v-model="floatingBannerRouteTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.routeTextColor, fontSize: floatingBannerRouteTextFontSize + 'px'}">Tuyến</span></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.dateTextColor">
                                            <input type="text" name="floating_banner[date_text_color]" class="form-control" :value="floatingBanner.dateTextColor" @change="floatingBanner.dateTextColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.dateTextColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[date_text_font_size]" class="form-control" v-model="floatingBannerDateTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.dateTextColor, fontSize: floatingBannerDateTextFontSize + 'px'}">Ngày</span></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td>
                                        <div class="input-group input-colorpicker color" v-bind:data-color="floatingBanner.startTimeTextColor">
                                            <input type="text" name="floating_banner[start_time_text_color]" class="form-control" :value="floatingBanner.startTimeTextColor" @change="floatingBanner.startTimeTextColor = $event.target.value">
                                            <span class="input-group-addon"><i :style="{backgroundColor: floatingBanner.startTimeTextColor}"></i></span>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="floating_banner[start_time_text_font_size]" class="form-control" v-model="floatingBannerStartTimeTextFontSize">
                                            <option v-for="n in (textSize.max - textSize.min + 1)" v-bind:value="(n - 1) + textSize.min">@{{ (n - 1) + textSize.min }}</option>
                                        </select>
                                    </td>
                                    <td><span :style="{color: floatingBanner.startTimeTextColor, fontSize: floatingBannerStartTimeTextFontSize + 'px'}">Khởi hành</span></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-sm btn-primary">{{ __('Lưu thiết lập') }}</button>
                </div>
            </div>
        </form>
    </div>
@stop
@push('scripts')
    <script>
        const SETTINGS = JSON.parse(atob('{{ base64_encode(json_encode($settings)) }}'));
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/settings.js?v=1.0.3') }}"></script>
@endpush
