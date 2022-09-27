@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Create bus type') }}</a></li>
        </ul>
        <form action="{{ route("bus-types.store") }}" method="post" class="form-horizontal form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Create bus type') }}</h4>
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
                    <label class="control-label col-md-2" for="bus-type-name">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="bus-type-name" name="name" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-seat-quantity">{{ __('Seat quantity') }} (*)</label>
                    <div class="col-md-3">
                        <input type="number" min="1" max="100" step="1" id="bus-type-seat-quantity" name="seat_quantity" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-quantity">{{ __('Status') }} (*)</label>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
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
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
