
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="index.html"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Create a Branch</a></li>
        </ul>
        <!-- END Navigation info -->

        <!-- Text Inputs -->
        <form action="{{ route("branches.store") }}" method="post" class="form-horizontal form-box">

            @csrf
            <h4 class="form-box-header">Create Branch</h4>
            <div></div>
            <div class="form-box-content">
                <!-- Input Sizes -->
                <div class="form-group">
                    <label class="control-label col-md-2" for="branch-form-location">Location (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="branch-form-location" name="location" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                        
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="branch-form-address">Address (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="branch-form-address" name="address" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                        
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="branch-form-city">City (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="branch-form-address" name="city" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                        
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2" for="branch-form-phone">Phone Number (*)</label>
                    <div class="col-md-3">
                        <input type="text" id="branch-form-phone" name="phone" class="form-control input-sm">
                    </div>
                    <div class="col-md-7">
                        
                    </div>
                </div>

                <div class="form-group form-actions">
                    <div class="col-md-10 col-md-offset-2">
                        <input type="submit" class="btn btn-success" value="Save changes">
                        
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop