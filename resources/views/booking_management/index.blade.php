
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Quản lý đặt chỗ') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="text-right">
                <a href="{{ route('booking.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Đặt chỗ') }}</a>
            </div>
        </div>
        <form method="get">
            @csrf
            <div class="row">
                <div class="col-md-2 form-group">
                    <label class="control-label">{{ __('Chọn ngày') }}</label>
                    <input type="text" class="form-control" name="start_date">
                </div>
                <div class="col-md-3">
                    <label class="control-label">{{ __('Tuyến') }}</label>
                    <input type="text" class="form-control" name="route_id" value="{{ request('route_id') }}">
                </div>
                <div class="col-md-3">
                    <label class="control-label">{{ __('Tên khách hàng') }}</label>
                    <input type="text" class="form-control" name="customer_name" value="{{ request('customer_name') }}">
                </div>
                <div class="col-md-2">
                    <label class="control-label">{{ __('Phone') }}</label>
                    <input type="text" class="form-control" name="customer_phone" value="{{ request('customer_phone') }}">
                </div>
                <div class="col-md-1">
                    <label class="control-label">&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-primary">{{ __('Search') }}</button>
                    </div>
                </div>
            </div>
        </form>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>{{ __('Tuyến') }}</th>
                    <th>{{ __('Ngày K/H') }}</th>
                    <th>{{ __('Giờ K/H') }}</th>
                    <th>{{ __('Tên khách hàng') }}</th>
                    <th>{{ __('Số phone') }}</th>
                    <th>{{ __('Số ghế') }}</th>
                    <th>{{ __('Tình trạng') }}</th>
                    <th>{{ __('Xe số') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($order_details as $index => $order_detail)
                    <tr>
                        <td>{{ $index }}</td>
                        <td>{{ $order_detail->route->name ?? '' }}</td>
                        <td>{{ $order_detail->bus_order->date_to_start }}</td>
                        <td>{{ $order_detail->time_to_start }}</td>
                        <td>{{ $order_detail->customer_book->customer->name ?? '' }}</td>
                        <td>{{ $order_detail->customer_book->customer->phone ?? '' }}</td>
                        <td>{{ $order_detail->seat_id }}</td>
                        <td>{{ $order_detail->seat_status }}</td>
                        <td></td>
                        <td class="text-center" width="150">
                            <div class="btn-group">
                                <a href="{{ route('booking_management.bus_orders.cancel', ['bus-order'  => $order_detail]) }}" data-toggle="tooltip" title="Cancel" class="btn btn-xs btn-danger">{{ __('Hủy chỗ') }}</a>
                                @if($order_detail->seat_status != 'complete')
                                    <a href="javascript:void()" data-toggle="tooltip" title="Confirm" class="btn btn-xs btn-success">{{ __('Thanh toán') }}</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {!! $order_details->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
