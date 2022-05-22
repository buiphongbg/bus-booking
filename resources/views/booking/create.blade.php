
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="index.html"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Create a Booking</a></li>
        </ul>
        <!-- END Navigation info -->

        <h5><small>Current Location:</small> {{ $user->location->name }}</h5>
        <!-- Text Inputs -->
        <form action="" method="post" class="form-horizontal form-box">

            @csrf
            <h4 class="form-box-header">Booking Form</h4>
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chon Noi Di</label>
                    <div class="col-md-2">
                        <select id="example-select-chosen" name="example-select-chosen" class="form-control">
                            @foreach($locations as $localItem)
                                <option value="{{ $localItem->id }}" 
                                        @if($localItem->id == $user->location->id) "selected" @endif>{{ $localItem->name }}</option>
                            @endforeach
                        </select>
                       
                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chon Noi Den</label>
                    <div class="col-md-2">
                        <select id="example-select-chosen" name="example-select-chosen" class="form-control">
                            <option>Ho Chi Minh</option>
                            <option>Phan Thiet</option>
                            <option>Mui Ne</option>
                            <option>Dien Khanh</option>
                            <option>Nha Trang</option>
                        </select>
                       
                    </div>
                    <label class="control-label col-md-1" for="example-select-chosen">Chon Loai Xe</label>
                    <div class="col-md-2">
                        <select id="example-select-chosen" name="example-select-chosen" class="form-control">
                            @foreach($busTypes as $busItem)
                                <option value="{{ $busItem->id }}">{{ $busItem->name }}</option>
                            @endforeach
                        </select>
                       
                    </div>
                    <div class="col-md-3"></div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-1" for="example-select-chosen">Chon Ngay Di</label>
                    <div class="col-md-2">
                        <div class="input-group date input-datepicker" data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}" data-date-format="dd-mm-yyyy">
                            <input type="text" id="example-input-datepicker2" name="example-input-datepicker2" class="form-control">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                   
                    <label class="control-label col-md-1" for="example-input-timepicker">Chon Gio Di</label>
                    <div class="col-md-2">
                        <div class="input-group bootstrap-timepicker">
                            <input type="text" id="example-input-timepicker" name="example-input-timepicker" class="form-control input-timepicker">
                            <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>
                        </div>
                    </div>
                    <div class="col-md-6"></div>
                </div>
                

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-1">
                        <input type="submit" class="btn btn-success" value="Submit">
                        
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop