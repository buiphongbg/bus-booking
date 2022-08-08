
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">View/Print Bus Form</a></li>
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
        <form action="" method="get" class="form-horizontal form-box" id="filter-booking-form">
            @csrf
            <input type="hidden" name="agent_code"/>
            <h4 class="form-box-header">View/Print Bus Form <small>v2.0.2</small></h4>
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn nơi đi</label>
                    <div class="col-md-2">
                        @php($fromLocationId = request('from_id', $user->location->id))
                        <select id="from-select-chosen" name="from_id" class="form-control can-check-price-input">
                            <option value="0">{{ __('Chọn nơi đi') }}</option>
                            @foreach($from_locations as $from_location)
                                <option value="{{ $from_location->id }}"
                                @if($from_location->id == $fromLocationId) selected @endif>{{ $from_location->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn nơi đến</label>
                    <div class="col-md-2">
                        <select id="to-select-chosen" name="to_id" class="form-control can-check-price-input" data-value="{{ request('to_id') }}">
                            <option value="0">{{ __('Chọn nơi đến') }}</option>
                        </select>
                    </div>
                    <div class="col-md-3"></div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chọn ngày đi</label>
                    <div class="col-md-2">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="khoihanh-input-datepicker2" name="pickup_date" class="form-control can-check-price-input" value="{{ request('pickup_date') }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>

                    <label class="control-label col-md-1" for="example-input-timepicker">Chọn giờ đi</label>
                    <div class="col-md-2">
                        <select id="hour-select-choosen" name="route_hour_id" class="form-control can-check-price-input" data-value="{{ request('route_hour_id') }}">
                        </select>
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-1">
                        <input type="submit" class="btn btn-success" value="{{ __('Xem') }}">
                    </div>
                </div>
            </div>
        </form>
        <div id="booking-seats-form" class="mt-10 mb-10">

        </div>
    </div>
    <!-- END Page Content -->

    <!-- END Inner Container -->
@stop

@push('scripts')
    <script src="https://unpkg.com/dayjs@1.8.21/dayjs.min.js"></script>
    <script src="https://unpkg.com/dayjs@1.8.21/plugin/customParseFormat.js"></script>
    <script src="{{ asset('js/booking_view_form.js?v=1.0.0') }}"></script>
@endpush
