@extends('layouts.master')
@section('title', 'Invoices')
@section('content')
    @inject('routeService', 'App\Services\RouteService')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Invoice Management') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-6">
                    {{ __('Invoice Management') }}
                </div>
                <div class="col-md-6 text-right">

                </div>
            </div>
        </div>
        <form method="get" class="form-filter-report">
            @csrf
            <div class="row">
                <div class="col-md-2 form-group">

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
                    <th>{{ __('STT') }}</th>
                    <th>{{ __('Số hóa đơn') }}</th>
                    <th>{{ __('Tên khách') }}</th>
                    <th>{{ __('Số ĐT') }}</th>
                    <th>{{ __('Ngày tạo') }}</th>
                    <th>{{ __('Tuyến xe') }}</th>
                    <th>{{ __('Tuyến xe chính') }}</th>
                    <th>{{ __('Ngày K/H') }}</th>
                    <th>{{ __('Giờ K/H') }}</th>
                </tr>
            </thead>
            <tbody>
                @if(!empty($invoices))
                    @foreach($invoices as $index => $invoice)
                        @php($index = (request('page', 1) - 1) * $page_size + ($index +1))
                        <tr>
                            <td>{{ $index }}</td>
                            <td>{{ $invoice->code }}</td>
                            <td>{{ $invoice->customer->name ?? '' }}</td>
                            <td>{{ $invoice->customer->phone ?? '' }}</td>
                            <td>{{ format_date('d/m/Y', $invoice->created_at) }}</td>
                            <td></td>
                            <td>{{ !empty($invoice->bus_order) ? $routeService->getRouteName($invoice->bus_order->route) : '' }}</td>
                            <td>{{ !empty($invoice->bus_order) ? format_date('d/m/Y', $invoice->bus_order->date_to_start) : '' }}</td>
                            <td></td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
        </div>
    </div>
@stop
