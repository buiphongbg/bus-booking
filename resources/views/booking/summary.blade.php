@extends('layouts.master')

@section('content')
    <style>
        @media print {
            header, footer, #nav-info {
                display: none;
            }
            #booking-invoice {
                width: 800px;
            }
            #booking-invoice table, #booking-invoice table th, #booking-invoice table td {
                border: 1px solid #ddd;
            }
            #booking-invoice .row:after {
                content: '';
                display: table;
                clear: both;
            }
            #booking-invoice .col-md-6 {
                width: 50%;
                float: left;
            }
        }
    </style>
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Hóa đơn đặt chỗ</a></li>
        </ul>
        <!-- END Navigation info -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div id="booking-invoice" class="row">
            <div class="col-md-8 col-md-offset-2">
                <!-- Invoice Tile -->
                <div class="dash-tile dash-tile-dark no-opacity remove-margin">
                    <!-- Content -->
                    <div class="dash-tile-content">
                        <div class="dash-tile-content-inner-fluid dash-tile-content-light">
                            <!-- Addresses -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div><strong>Thông tin khách hàng:</strong></div>
                                    <div><strong>Họ tên: </strong>{{ $customer->name }}</div>
                                    <div><strong>Email: </strong>{{ $customer->email }}</div>
                                    <div><strong>Điện thoại: </strong>{{ $customer->phone }}</div>
                                </div>
                                <div class="col-md-5 col-md-offset-1">
                                    <div><strong>Thông tin chuyến xe:</strong></div>
                                    <div><strong>Tuyến: </strong>{{ $bus_order->route->from_location->name . ' - ' . $bus_order->route->to_location->name }}</div>
                                    <div><strong>Ngày khởi hành: </strong>{{ $bus_order->ngay_khoi_hanh }}</div>
                                    <div><strong>Thời gian đón: </strong></div>
                                </div>
                            </div>
                            <!-- END Addresses -->

                            <!-- Product Table -->
                            <table class="table table-borderless table-hover">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Tuyến</th>
                                        <th>Số ghế</th>
                                        <th>Giá</th>
                                        <th>Thời gian đón</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order_details as $index => $order_detail)
                                        <tr class="success">
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $order_detail->route->from_location->name . ' - ' . $order_detail->route->to_location->name }}</td>
                                            <td>{{ $order_detail->seat_id }}</td>
                                            <td>{{ number_format($order_detail->price) }}</td>
                                            <td>{{ $order_detail->time_to_start }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- END Product Table -->
                        </div>
                    </div>
                    <!-- END Content -->
                </div>
                <!-- END Invoice Tile -->
            </div>
        </div>
    </div>
@stop
