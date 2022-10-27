@extends('layouts.master')
@section('title', 'Booking form')
@if(!empty($seat_colors))
    @push('styles')
        <style>
            @media not print {
                @if(!empty($seat_colors['free']))
                    .seat-item.available {
                        background-color: {{ $seat_colors['free'] }}  !important;
                    }
                @endif
                @if(!empty($seat_colors['reserved']))
                    .seat-item.confirm {
                        background-color: {{ $seat_colors['reserved'] }}  !important;
                    }
                @endif
                @if(!empty($seat_colors['booked']))
                    .seat-item.complete {
                        background-color: {{ $seat_colors['booked'] }}  !important;
                    }
                @endif
                @if(!empty($seat_colors['selected']))
                    .seat-item.booked-item {
                        background-color: {{ $seat_colors['selected'] }}  !important;
                    }
                @endif
                @if(!empty($seat_colors['selected']))
                    .seat-item.booked-item {
                        background-color: {{ $seat_colors['selected'] }}  !important;
                    }
               @endif
            }
            .list-booked-seats-info .booked {
                background-color: {{ $seat_colors['booked'] ?? '#ffffff' }};
                color: #fff;
            }
            .list-booked-seats-info .reserved {
                background-color: {{ $seat_colors['reserved'] ?? '#ffffff' }};
                color: #fff;
            }
            #bus-layout .bus-booking-info {
                background-color: {{ $floating_banner['background_color'] ?? '#ffe124' }};
                color: {{ $floating_banner['text_color'] ?? '#333' }};
            }
            .bus-booking-info .booked-seat {
                color: {{ $floating_banner['booked_text_color'] ?? '#333' }};
                font-size: {{ $floating_banner['booked_text_font_size'] ?? 14 }}px;
            }
            .bus-booking-info .reserved-seat {
                color: {{ $floating_banner['reserved_text_color'] ?? '#333' }};
                font-size: {{ $floating_banner['reserved_text_font_size'] ?? 14 }}px;
            }
            .bus-booking-info .free-seat {
                color: {{ $floating_banner['free_text_color'] ?? '#333' }};
                font-size: {{ $floating_banner['free_text_font_size'] ?? 14 }}px;
            }
            .bus-booking-info .date-value {
                color: {{ $floating_banner['date_text_color'] ?? '#333' }};
                font-size: {{ $floating_banner['date_text_font_size'] ?? 14 }}px;
            }
            .bus-booking-info .route-value {
                color: {{ $floating_banner['route_text_color'] ?? '#333' }};
                font-size: {{ $floating_banner['route_text_font_size'] ?? 14 }}px;
            }
            .bus-booking-info .start-time-value {
                color: {{ $floating_banner['start_time_text_color'] ?? '#333' }};
                font-size: {{ $floating_banner['start_time_text_font_size'] ?? 14 }}px;
            }
        </style>
    @endpush
@endif
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="index.html"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Create a Booking</a></li>
        </ul>
        <!-- END Navigation info -->

        <h5><small>Current Location:</small> {{ $user->location->name }}</h5>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Text Inputs -->
        <form action="" method="post" class="form-horizontal form-box" id="filter-booking-form">
            @csrf
            <input type="hidden" name="agent_code" value="{{ $preload_data['agent_code'] }}"/>
            <input type="hidden" name="preload_bus_code" value="{{ $preload_data['bus_code'] }}"/>
            <h4 class="form-box-header">Booking Form</h4>
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-1 col-sm-2" for="example-select-chosen">Chọn nơi đi</label>
                    <div class="col-md-2 col-sm-4">
                        @php($from_id = !empty($preload_data['from_id']) ? $preload_data['from_id'] : $user->location->id)
                        <select id="from-select-chosen" name="from_id" class="form-control can-check-price-input" required>
                            <option value="">{{ __('Chọn nơi đi') }}</option>
                            @foreach($from_locations as $from_location)
                                <option value="{{ $from_location->id }}"
                                        @if($from_location->id == $from_id) selected @endif>{{ $from_location->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <label class="control-label col-md-1 col-sm-2" for="example-select-chosen">Chọn nơi đến</label>
                    <div class="col-md-2 col-sm-4">
                        <select id="to-select-chosen" name="to_id" class="form-control can-check-price-input" required data-id="{{ $preload_data['to_id'] }}">
                            <option value="">{{ __('Chọn nơi đến') }}</option>
                        </select>
                    </div>
                    <label class="control-label col-md-1 col-sm-2" for="bus-select-chosen">Chọn loại xe</label>
                    <div class="col-md-2 col-sm-4">
                        <select id="bus-select-chosen" name="bus_type_id" class="form-control can-check-price-input">
                            @foreach($busTypes as $busItem)
                                <option value="{{ $busItem->id }}" @if($preload_data['bus_type_id'] == $busItem->id) selected @endif>{{ $busItem->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="col-md-3"></div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-1 col-sm-2" for="example-select-chosen">Chọn ngày đi</label>
                    <div class="col-md-2 col-sm-4">
                        <div class="input-group date booking-datepicker pickup-date"
                             data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                             data-date-format="dd-mm-yyyy"
                             data-date-min-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                             data-end-date="{{ !empty($limit_date) ? format_date('d-m-Y', $limit_date) : '' }}"
                             data-dates="{{ base64_encode(json_encode($holidays)) }}"
                        >
                            <input type="text" id="khoihanh-input-datepicker2" name="pickup_date" class="form-control can-check-price-input" required value="{{ $preload_data['pickup_date'] }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>

                    <label class="control-label col-md-1 col-sm-2" for="example-input-timepicker">Chọn giờ đi</label>
                    <div class="col-md-2 col-sm-4">
                        <select id="hour-select-choosen" name="route_hour_id" class="form-control can-check-price-input" required data-hour="{{ $preload_data['start_hour'] }}">
                            @if(!empty($route_hours))
                                @foreach($route_hours as $hour => $id)
                                    <option value="{{ $id }}" @if($preload_data['start_hour'] == $hour) selected @endif>{{ $hour }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12">
                        Giá vé: <span id="gia-ve-xe"></span>
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-1">
                        <input type="submit" class="btn btn-success" value="Submit">
                    </div>
                </div>
            </div>
        </form>
        <div id="booking-seats-form" class="mt-10 mb-10">

        </div>
        <input type="hidden" id="current-booking-id"/>
        <div id="modal-confirm-booking" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-confirm-booking" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">Thông Tin Khách Hàng Mua Vé</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <form class="customer-booking-form">
                            <div class="customer-inputs">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Số di động (<b style="color:red">*</b>)</label>
                                            <input type="text" class="form-control" name="phone" required autocomplete="off"/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label">Mã VIP</label>
                                            <input type="text" class="form-control" name="vip_number" readonly/>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="control-label">Họ và tên Khách Hàng (<b style="color:red">*</b>)</label>
                                            <input type="text" class="form-control" name="name" required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="control-label">Số điện thoại khác</label>
                                            <input type="text" class="form-control" name="alt_phone"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="control-label">Email</label>
                                            <input type="text" class="form-control" name="email"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label class="control-label">Ghi chú</label>
                                            <textarea class="form-control" id="note-textarea" rows="3" name="note"></textarea>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="control-label">{{ __('Phương thức thanh toán') }}</label>
                                        <div>
                                            <label class="radio-inline" for="radio-payment-method-none">
                                                <input type="radio" name="payment_method" value="" id="radio-payment-method-none"/>
                                                {{ __('Chưa thanh toán') }}
                                            </label>
                                            <label class="radio-inline" for="radio-payment-method-cash">
                                                <input type="radio" name="payment_method" value="cash" id="radio-payment-method-cash"/>
                                                {{ __('Tiền mặt') }}
                                            </label>
                                            <label class="radio-inline" for="radio-payment-method-transfer">
                                                <input type="radio" name="payment_method" value="transfer" id="radio-payment-method-transfer"/>
                                                {{ __('Chuyển khoản') }}
                                            </label>
                                            <label class="radio-inline" for="radio-payment-method-agency">
                                                <input type="radio" name="payment_method" value="agency" id="radio-payment-method-agency"/>
                                                {{ __('Thu đại lý') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-primary waves-effect waves-light" onclick="confirmBooking()">Xác nhận</button>
                        <div class="jumbotron">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop

@push('scripts')
    <script src="{{ asset('plugins/jquery-autocomplete/jquery.autocomplete.min.js') }}"></script>
    <script src="{{ asset('js/booking.js?v=1.2.7') }}"></script>
@endpush
