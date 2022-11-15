@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update bus driver') }}</a></li>
        </ul>
        <form action="{{ route('bus.update', $bu) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update bus infomation') }}</h4>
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
                    <label class="control-label col-md-2" for="bus-plate-number">{{ __('Plate Number') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-plate-number" name="plate_number" value="{{ $bu->plate_number }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-registration">{{ __('Registration') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-registration" name="registration" value="{{ \Carbon\Carbon::parse($bu->registration)->format('d-m-Y') }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                        <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-exp">{{ __('Expire') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-exp" name="exp" value="{{ \Carbon\Carbon::parse($bu->exp)->format('d-m-Y') }}" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">
                        <small>(<i>dd-mm-yyyy</i>)</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-bus-type-id">{{ __('Bus Type') }} (*)</label>
                    <div class="col-md-3">
                        <select name="bus_type_id" id="bus-bus-type-id" style="width: 100%;">
                            @foreach($busTypes as $key => $item)
                                <option value="{{ $key }}" @if($bu->bus_type_id == $key) selected @endif>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-last-location">{{ __('Current Location') }} <small>(Bus Driver Location)</small></label>
                    <div class="col-md-3">
                        <select name="current_location" id="bus-current-location" style="width: 100%;">
                            <option value=""></option>
                            @foreach($locations as $key => $item)
                                <option value="{{ $key }}" @if($bu->current_location == $key) selected @endif>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-work-status">{{ __('Work Status') }} (*)</label>
                    <div class="col-md-3">

                        <select name="work_status" id="bus-work-status" style="width: 100%;">
                            @foreach($workStatus as $key => $item)
                                <option value="{{ $key }}" @if($bu->work_status == $key) selected @endif>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-status">{{ __('Status') }} (*)</label>
                    <div class="col-md-3">

                        <select name="status" id="bus-status" style="width: 100%;">
                            @foreach($status as $key => $item)
                                <option value="{{ $key }}" @if($bu->status == $key) selected @endif>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">
                    </div>
                </div>


                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="hidden" name="created_by" value=" {{ Auth::user()->id }}" />
                        <input type="submit" class="btn btn-success" value="{{ __('Update') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
