@extends('layouts.master')
@section('title', 'Role Management')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Role management') }}</a></li>
        </ul>
        <form action="{{ route("roles.update", $role) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update role') }}</h4>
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
                    <label class="control-label col-md-2">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control input-sm" value="{{ $role->name }}">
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
