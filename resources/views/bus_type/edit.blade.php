@extends('layouts.master')
@section('title', 'Bus Type')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update bus type') }}</a></li>
        </ul>
        <form action="{{ route("bus-types.update", $bus_type) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update bus type') }}</h4>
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
                        <input type="text" id="bus-type-name" name="name" class="form-control input-sm" value="{{ $bus_type->name }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-quantity">{{ __('Seat quantity') }} (*)</label>
                    <div class="col-md-3">
                        <input type="number" min="1" max="100" step="1" id="bus-type-quantity" name="seat_quantity" class="form-control input-sm" value="{{ $bus_type->seat_quantity }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-quantity">{{ __('Number of columns') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="1" max="100" step="1" id="bus-type-quantity" name="columns" class="form-control input-sm" value="">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-quantity">{{ __('Number of rows (upper level)') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="1" max="100" step="1" id="bus-type-quantity" name="upper_rows" class="form-control input-sm" value="">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-quantity">{{ __('Number of rows (lower level') }}</label>
                    <div class="col-md-3">
                        <input type="number" min="1" max="100" step="1" id="bus-type-quantity" name="lower_rows" class="form-control input-sm" value="">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="bus-type-quantity">{{ __('Number of back seats') }} (*)</label>
                    <div class="col-md-3">
                        <input type="number" min="1" max="100" step="1" id="bus-type-quantity" name="back_seats" class="form-control input-sm" value="">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <a href="{{ route('bus-types.draw', $bus_type->id) }}" class="btn btn-primary">{{ __('Draw') }}</a>
                        <input type="submit" class="btn btn-success" value="{{ __('Save changes') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
