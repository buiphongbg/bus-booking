@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Create user') }}</a></li>
        </ul>
        <form action="{{ route("users.store") }}" method="post" class="form-horizontal form-box">
            @csrf
            <h4 class="form-box-header">{{ __('Create user') }}</h4>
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
                    <label class="control-label col-md-2" for="user-name">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="user-name" name="name" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="user-email">{{ __('Email') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="user-email" name="email" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="user-password">{{ __('Password') }} (*)</label>
                    <div class="col-md-3">
                        <input type="password" id="user-password" name="password" class="form-control input-sm" required>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2">Status</label>
                    <div class="col-md-4">
                        <label class="radio-inline" for="example-radio-status1">
                            <input type="radio" id="radio-status1" name="status" value="1" checked> Active
                        </label>
                        <label class="radio-inline" for="example-radio-status2">
                            <input type="radio" id="radio-status2" name="status" value="0"> Inactive
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="user-email">{{ __('Locations') }} (*)</label>
                    <div class="col-md-3">
                        <select name="location_id" class="form-control select-select2">
                            @if(!empty($locations))
                                @foreach($locations as $key => $item)
                                    <option value="{{ $key }}">{{ $item }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="user-email">{{ __('Role') }} (*)</label>
                    <div class="col-md-3">
                        <select name="role_ids[]" class="form-control select-select2" multiple>
                            @if(!empty($roles))
                                @foreach($roles as $roleId => $name)
                                    <option value="{{ $roleId }}">{{ $name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="submit" class="btn btn-success" value="{{ __('Create User') }}">
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
