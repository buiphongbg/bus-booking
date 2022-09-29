
@extends('layouts.master')
@section('title', 'Customer management')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Customer listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-5 col-md-offset-3">
                    <form method="get">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" id="customer-search-box" class="form-control customer-search-box" placeholder="{{ __('Tìm kiếm ...') }}" name="search_key" value="{{ request('search_key') }}">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <div class="input-group">
                                        <select class="form-control" name="order_type">
                                            <option value="">{{ __('Lựa chọn sắp xếp') }}</option>
                                            @foreach($orderItems as $key => $title)
                                                <option value="{{ $key }}" @if(request('order_type') == $key) selected @endif>{{ $title }}</option>
                                            @endforeach
                                        </select>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('customers.create') }}" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i> {{ __('Add customer') }}</a>
                </div>
            </div>

        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px">{{ __('STT') }}</th>
                    <th class="cell-small text-center">{{ __('Customer ID') }}</th>
                    <th>{{ __('Họ Tên') }}</th>
                    <th>{{ __('Ngày sinh') }}</th>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Số ĐT') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('VIP code') }}</th>
                    <th>{{ __('Total VIP Score') }}</th>
                    <th>{{ __('Current VIP Score') }}</th>
                    <th>{{ __('Number of Offers') }}</th>
                    <th>{{ __('Recent order date') }}</th>
                    <th>{{ __('Recent # of booked') }}</th>
                    <th>{{ __('Recent Trip') }}</th>
                    <th>{{ __('Recent Act') }}</th>
                    <th>{{ __('Last Agent') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $index => $customer)
                    @php($index = (request('page', 1) - 1) * $limit + 1 + $index)
                    <tr>
                        <td class="text-center">{{ $index }}</td>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ format_date('d-m-Y', $customer->dob) }}</td>
                        <td>{{ $customer->identity_number }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->vip_number }}</td>
                        <td>{{ $customer->statistic->total_booked_count ?? 0 }}</td>
                        <td>{{ $customer->booked_count }}</td>
                        <td>{{ $customer->statistic->number_of_offers ?? 0 }}</td>
                        <td>{{ $customer->recent_order_at ?? '' }}</td>
                        <td>{{ $customer->recent_seats }}</td>
                        <td>{{ $customer->recent_route->name ?? '' }}</td>
                        <td>{{ $customer->recent_act_title }}</td>
                        <td>{{ $customer->last_agent->name ?? '' }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('customers.edit', $customer) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('{{ __('Confirm delete customer?') }}')">
                                    @method('delete')
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-times"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {!! $customers->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
