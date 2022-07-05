
@extends('layouts.master')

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
            <h4 class="form-box-header">Booking Form</h4>
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn nơi đi</label>
                    <div class="col-md-2">
                        <select id="from-select-chosen" name="from_id" class="form-control">
                            <option value="0">Chon noi di</option>
                            @foreach($locations as $localItem)
                                <option value="{{ $localItem->id }}"
                                        @if($localItem->id == $user->location->id) "selected" @endif>{{ $localItem->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn nơi đến</label>
                    <div class="col-md-2">
                        <select id="to-select-chosen" name="to_id" class="form-control">
                            <option value="0">Chon noi den</option>
                            @foreach($locations as $localItem)
                                <option value="{{ $localItem->id }}"
                                        @if($localItem->id == $user->location->id) "selected" @endif>{{ $localItem->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn loại xe</label>
                    <div class="col-md-2">
                        <select id="bus-select-chosen" name="bus_type_id" class="form-control can-check-price-input">
                            @foreach($busTypes as $busItem)
                                <option value="{{ $busItem->id }}">{{ $busItem->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="col-md-3"></div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn ngày đi</label>
                    <div class="col-md-2">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="khoihanh-input-datepicker2" name="pickup_date" class="form-control can-check-price-input">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>

                    <label class="control-label col-md-1" for="example-input-timepicker">Chọn giờ đi</label>
                    <div class="col-md-2">
                        <select id="hour-select-choosen" name="route_hour_id" class="form-control can-check-price-input">
                        </select>
                    </div>
                    <label class="control-label col-md-1" for="example-input-timepicker">Nhân viên đặt vé</label>
                    <div class="col-md-2">
                        <select id="agent-select-chosen" name="agent_id" class="form-control">
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <div class="col-md-12">
                        Gia ve: <span id="gia-ve-xe"></span>
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-1">
                        <input type="submit" class="btn btn-success" value="Submit">
                    </div>
                </div>
            </div>
        </form>
        <div id="booking-seats-form" class="mt-4 row">

        </div>
        <div class="text-center mt-5 hidden confirm-booking-items">
            <button class="btn btn-primary waves-effect waves-light" type="button" data-toggle="modal" data-target="#modal-confirm-booking">Xác nhận</button>
        </div>
        <div id="modal-confirm-booking" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modal-confirm-booking" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title mt-0" id="myModalLabel">Xác nhận đặt chỗ</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    </div>
                    <div class="modal-body">
                        <form class="customer-booking-form">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Họ tên</label>
                                        <input type="text" class="form-control" name="name" required/>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label">Email</label>
                                        <input type="text" class="form-control" name="email" required/>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="control-label">Số điện thoại</label>
                                        <input type="text" class="form-control" name="phone" required/>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary waves-effect" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary waves-effect waves-light" onclick="confirmBooking()">Xác nhận</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop

@push('scripts')
    <script src="{{ asset('js/booking.js') }}"></script>
@endpush
