@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update holiday') }}</a></li>
        </ul>
        <form action="{{ route("holidays.update", $holiday) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update holiday') }}</h4>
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
                    <label class="control-label col-md-2" for="holiday-start-date">{{ __('Start date') }} (*)</label>
                    <div class="col-md-3">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::parse($holiday->start_date)->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="holiday-start-date" name="start_date" class="form-control can-check-price-input" required value="{{ \Carbon\Carbon::parse($holiday->start_date)->format('d-m-Y') }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="holiday-end-date">{{ __('End date') }} (*)</label>
                    <div class="col-md-3">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::parse($holiday->end_date)->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="holiday-end-date" name="end_date" class="form-control can-check-price-input" required value="{{ \Carbon\Carbon::parse($holiday->end_date)->format('d-m-Y') }}">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="holiday-end-date">{{ __('Description') }} (*)</label>
                    <div class="col-md-3">
                        <textarea name="description" class="form-control">{{ $holiday->description }}</textarea>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="submit" class="btn btn-success" value="{{ __('Save changes') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
