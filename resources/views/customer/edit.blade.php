@extends('layouts.master')

@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Update customer') }}</a></li>
        </ul>
        <form action="{{ route("customers.update", $customer) }}" method="post" class="form-horizontal form-box">
            @method('put')
            @csrf
            <h4 class="form-box-header">{{ __('Update customer') }}</h4>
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
                    <label class="control-label col-md-2" for="customer-name">{{ __('Name') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="customer-name" name="name" class="form-control input-sm" value="{{ $customer->name }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="customer-phone">{{ __('Phone') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="customer-phone" name="phone" class="form-control input-sm" value="{{ $customer->phone }}">
                    </div>
                    <div class="col-md-7">

                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-2" for="customer-email">{{ __('Email') }} (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="customer-email" name="email" class="form-control input-sm" value="{{ $customer->email }}">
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
