@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update user') }}</a></li>
        </ul>
        <form action="{{ route("users.update", $user) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update user') }}</h4>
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
                        <input type="text" id="user-name" name="name" class="form-control input-sm" value="{{ $user->name }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="user-email">{{ __('Email') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="user-email" name="email" class="form-control input-sm" value="{{ $user->email }}">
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
