@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update route') }}</a></li>
        </ul>
        <form action="{{ route("routes.update", $route) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update route') }}</h4>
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
                    <label class="control-label col-md-2" for="from-select-chosen">{{ __('From location') }} (*)</label>
                    <div class="col-md-3">
                        <select id="from-select-chosen" name="from" class="form-control">
                            <option value="0">{{ __('Choose from location') }}</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @if($location->id == $route->from) selected @endif>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="to-select-chosen">{{ __('To location') }} (*)</label>
                    <div class="col-md-3">
                        <select id="to-select-chosen" name="to" class="form-control">
                            <option value="0">{{ __('Choose from location') }}</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" @if($location->id == $route->to) selected @endif>{{ $location->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="to-select-chosen">{{ __('Timer') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="timer" value="{{ $route->timer }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="parent-select-chosen">{{ __('Parent route') }} (*)</label>
                    <div class="col-md-3">
                        <select id="parent-select-chosen" name="parent" class="form-control">
                            <option value="0">{{ __('Choose parent route') }}</option>
                            @foreach($parent_routes as $parent_route)
                                <option value="{{ $parent_route->id }}" @if($parent_route->id == $route->parent) selected @endif>{{ $parent_route->name }}</option>
                            @endforeach
                        </select>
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
@push('scripts')
    <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('[name=timer]').inputmask("99:99");
        });
    </script>
@endpush
