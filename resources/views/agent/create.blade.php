@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Create employee') }}</a></li>
        </ul>
        <form action="{{ route("agents.store") }}" method="post" class="form-horizontal form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Create employee') }}</h4>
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
                    <label class="control-label col-md-2">{{ __('Agent code') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="code" class="form-control input-sm" required value="{{ $agent_code }}" readonly>
                    </div>
                    <div class="col-md-7">
                        <button type="button" class="btn btn-sm btn-primary" onclick="getAgentCode()">{{ __('Randomize') }}</button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Nickname') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="nickname" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="agent-dob">{{ __('Date Of Birth') }} (*)</label>
                    <div class="col-md-3">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="dob-input-datepicker2" name="dob" class="form-control" required>
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="agent-id">{{ __('ID') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="agent-id" name="identity_number" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="agent-phone">{{ __('Phone') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="agent-phone" name="phone" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Emergency Contact') }}</label>
                    <div class="col-md-3">
                        <input type="text" name="emergency_contact" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Address') }}</label>
                    <div class="col-md-3">
                        <input type="text" name="address" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">{{ __('Start Date') }}</label>
                    <div class="col-md-3">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="start-date-input-datepicker2" name="start_date" class="form-control">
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
                                    <option value="{{ $location->id }}">{{ $location->name }}</option>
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
                            <option value="1">{{ __('Active') }}</option>
                            <option value="0">{{ __('Inactive') }}</option>
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="submit" class="btn btn-success" value="{{ __('Create') }}">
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
