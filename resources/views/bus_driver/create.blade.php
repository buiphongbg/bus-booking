@extends('layouts.master')
@section('title', 'Bus Drivers')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Create bus Driver') }}</a></li>
        </ul>
        <form action="{{ route('bus-driver.store') }}" method="post" class="form-horizontal form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Create bus Driver') }}</h4>
            <div></div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-name">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-name" name="name" class="form-control input-sm" required value="{{ old('name') }}">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-dob">{{ __('Date of birth') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-dob" name="dob" class="form-control input-sm" required value="{{ old('dob') }}">
                    </div>
                    <div class="col-md-7">
                    <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-personal-id">{{ __('Personal ID') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-personal-id" name="personal_id" class="form-control input-sm" required value="{{ old('personal_id') }}">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-license">{{ __('License') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-license" name="license" class="form-control input-sm" required value="{{ old('license') }}">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-license-exp">{{ __('License Exp') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-license-exp" name="license_exp" class="form-control input-sm" required value="{{ old('license_exp') }}">
                    </div>
                    <div class="col-md-7">
                    <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-phone">{{ __('Phone Number') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-phone" name="phone" class="form-control input-sm" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-phone-alt">{{ __('Alt Phone Number') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-phone-alt" name="phone_alt" class="form-control input-sm" value="{{ old('phone_alt') }}">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-address">{{ __('Address') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-address" name="address" class="form-control input-sm" value="{{ old('address') }}">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-start-date">{{ __('Start Date') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-start-date" name="start_date" class="form-control input-sm" value="{{ old('start_date') }}">
                    </div>
                    <div class="col-md-7">
                    <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-current-location">{{ __('Current Location') }} <small>(Bus Driver Location)</small></label>
                    <div class="col-md-3">
                        <select name="current_location" id="bus-driver-current-location">
                            @foreach($locations as $key => $item)
                                <option value="{{ $key }}">{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="hidden" name="work_status" value="free" />
                        <input type="hidden" name="status" value="1" />
                        <input type="submit" class="btn btn-success" value="{{ __('Create') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
