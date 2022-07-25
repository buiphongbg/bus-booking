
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
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th><i class="fa fa-user"></i> {{ __('Name') }}</th>
                    <th><i class="fa fa-envelope-o"></i> {{ __('Phone') }}</th>
                    <th><i class="fa fa-envelope-o"></i> {{ __('Email') }}</th>
                    <th><i class="fa fa-envelope-o"></i> {{ __('Vip number') }}</th>
                    <th><i class="fa fa-envelope-o"></i> {{ __('Booked count') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td class="text-center hidden-xs hidden-sm">{{ $customer->id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->vip_number }}</td>
                        <td>{{ $customer->booked_count }}</td>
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
