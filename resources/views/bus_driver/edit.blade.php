@extends('layouts.master')
@section('title', 'Bus Drivers')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update bus driver') }}</a></li>
        </ul>
        <form action="{{ route("bus-driver.update", $busDriver) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update bus driver') }}</h4>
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
                        <input type="text" id="bus-driver-name" name="name" value="{{ $busDriver->name }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-dob">{{ __('Date of birth') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-dob" name="dob" value="{{ \Carbon\Carbon::parse($busDriver->dob)->format('d-m-Y') }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                        <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-personal-id">{{ __('Personal ID') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-personal-id" name="personal_id" value="{{ $busDriver->personal_id }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-license">{{ __('License') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-license" name="license" value="{{ $busDriver->license }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-license-exp">{{ __('License Exp') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-license-exp" name="license_exp" value="{{ \Carbon\Carbon::parse($busDriver->license_exp)->format('d-m-Y') }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                        <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-phone">{{ __('Phone Number') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-phone" name="phone" value="{{ $busDriver->phone }}"  class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-phone-alt">{{ __('Alt Phone Number') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-phone-alt" name="phone_alt" value="{{ $busDriver->phone_alt }}"  class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-address">{{ __('Address') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-address" name="address" value="{{ $busDriver->address }}"  class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-start-date">{{ __('Start Date') }}</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-driver-start-date" name="start_date" value="{{ \Carbon\Carbon::parse($busDriver->start_date)->format('d-m-Y') }}" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                        <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-current-location">{{ __('Current Location') }} <small>(Bus Driver Location)</small></label>
                    <div class="col-md-3">
                        <select name="current_location" id="bus-driver-current-location">
                            <option value="0"></option>
                            @foreach($locations as $key => $item)
                                <option value="{{ $key }}" @if($busDriver->current_location == $key) selected @endif>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-driver-work-status">{{ __('Work Status') }}</label>
                    <div class="col-md-3">
                        <select name="work_status" id="bus-driver-work-status">
                            @foreach($work_status as $key2 => $item2)
                                <option value="{{ $key2 }}" @if($busDriver->work_status == $key2) selected @endif>{{ $item2 }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="hidden" name="status" value="1" />
                        <input type="submit" class="btn btn-success" value="{{ __('Update') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
