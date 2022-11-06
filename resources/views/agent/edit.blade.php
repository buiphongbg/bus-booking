@extends('layouts.master')
@section('title', 'Employees management')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update employee') }}</a></li>
        </ul>
        <form action="{{ route("agents.update", $agent) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update employee') }}</h4>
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
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Agent code') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="code" class="form-control input-sm" required value="{{ $agent->code }}" readonly>
                    </div>
                    <div class="col-md-7">
                        <button type="button" class="btn btn-sm btn-primary" onclick="getAgentCode()">{{ __('Randomize') }}</button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control input-sm" required value="{{ $agent->name}}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Nickname') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="nickname" class="form-control input-sm" required value="{{ $agent->nickname}}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="agent-dob">{{ __('Date Of Birth') }} (*)</label>
                    <div class="col-md-3">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::parse($agent->dob)->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="dob-input-datepicker2" name="dob" class="form-control" required value="{{ \Carbon\Carbon::parse($agent->dob)->format('d-m-Y') }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="agent-id">{{ __('ID') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="agent-id" name="identity_number" class="form-control input-sm" required value="{{ $agent->identity_number }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="agent-phone">{{ __('Phone') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="agent-phone" name="phone" class="form-control input-sm" required value="{{ $agent->phone }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Emergency Contact') }}</label>
                    <div class="col-md-3">
                        <input type="text" name="emergency_contact" class="form-control input-sm" value="{{ $agent->emergency_contact }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Address') }}</label>
                    <div class="col-md-3">
                        <input type="text" name="address" class="form-control input-sm" value="{{ $agent->address }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    @php($start_date = !empty($agent->start_date) ? \Carbon\Carbon::parse($agent->start_date)->format('d-m-Y') : '')
                    <label class="control-label col-md-2">{{ __('Start Date') }}</label>
                    <div class="col-md-3">
                        <div class="input-group date input-datepicker" data-date="{{ $start_date }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="start-date-input-datepicker2" name="start_date" class="form-control" value="{{ $start_date }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Location') }} (*)</label>
                    <div class="col-md-3">
                        <select class="form-control" name="location_id">
                            @if(!empty($locations))
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" @if($agent->location_id == $location->id) selected @endif>{{ $location->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Status') }} (*)</label>
                    <div class="col-md-3">
                        <select class="form-control" name="status">
                            <option value="1" @if($agent->status == 1) selected @endif>{{ __('Active') }}</option>
                            <option value="0" @if($agent->status == 0) selected @endif>{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="submit" class="btn btn-success" value="{{ __('Save changes') }}">
                        <a href="{{ route('agents.index') }}" class="btn btn-default">{{ __('Cancel') }}</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
@push('scripts')
    <script src="{{ asset('js/agent-management.js?v=1.0.0') }}"></script>
@endpush
