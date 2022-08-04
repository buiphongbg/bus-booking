
@extends('layouts.master')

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
            <div class="text-right">
                <a href="{{ route('customers.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Add customer') }}</a>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center">{{ __('STT') }}</th>
                    <th class="cell-small text-center">{{ __('Customer ID') }}</th>
                    <th>{{ __('Họ Tên') }}</th>
                    <th>{{ __('Ngày sinh') }}</th>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('Số ĐT') }}</th>
                    <th>{{ __('VIP code') }}</th>
                    <th>{{ __('Total VIP Score') }}</th>
                    <th>{{ __('Current VIP Score') }}</th>
                    <th>{{ __('Number of Offers') }}</th>
                    <th>{{ __('Recent order date') }}</th>
                    <th>{{ __('Recent # of booked') }}</th>
                    <th>{{ __('Recent Trip') }}</th>
                    <th>{{ __('Recent Act') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $index => $customer)
                    @php($index = (request('page', 1) - 1) * $limit + 1 + $index)
                    <tr>
                        <td>{{ $index }}</td>
                        <td>{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->dob }}</td>
                        <td>{{ $customer->identity_number }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->vip_number }}</td>
                        <td>{{ $customer->statistic->total_booked_count ?? 0 }}</td>
                        <td>{{ $customer->booked_count }}</td>
                        <td></td>
                        <td>{{ $customer->statistic->last_order_time ?? '' }}</td>
                        <td>{{ $customer->statistic->last_book_detail->bus_order->code ?? '' }}</td>
                        <td></td>
                        <td>{{ $customer->statistic->last_act ?? '' }}</td>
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
