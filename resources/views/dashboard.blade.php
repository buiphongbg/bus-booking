@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="index.html"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Dashboard</a></li>
        </ul>
        <!-- END Navigation info -->

        <!-- Nav Dash -->
        <ul class="nav-dash">
            <li>
                <a href="javascript:void(0)" data-toggle="tooltip" title="Users" class="animation-fadeIn">
                    <i class="fa fa-user"></i>
                </a>
            </li>
        </ul>
        <!-- END Nav Dash -->

        <!-- Tiles -->
        <!-- Row 1 -->
        <div class="dash-tiles row">
            <!-- Column 1 of Row 1 -->
            <div class="col-sm-3">
                <!-- Total Users Tile -->
                <div class="dash-tile dash-tile-ocean clearfix animation-pullDown">
                    <div class="dash-tile-header">
                        <div class="dash-tile-options">
                            <div class="btn-group">

                            </div>
                        </div>
                        Total Customers
                    </div>
                    <div class="dash-tile-icon"><i class="fa fa-users"></i></div>
                    <div class="dash-tile-text">{{ $totalCustomer }}</div>
                </div>
                <!-- END Total Users Tile -->
            </div>
            <!-- END Column 1 of Row 1 -->
        </div>
        <!-- END Row 1 -->
    </div>
    <!-- END Page Content -->
<!-- END Inner Container -->
@stop
