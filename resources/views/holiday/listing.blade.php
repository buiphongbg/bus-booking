
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Holiday listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="text-right">
                <a href="{{ route('holidays.create') }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Add holiday') }}</a>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th><i class="fa fa-calendar"></i> {{ __('Start date') }}</th>
                    <th><i class="fa fa-calendar"></i> {{ __('End date') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($holidays as $holiday)
                    <tr>
                        <td class="text-center hidden-xs hidden-sm">{{ $holiday->id }}</td>
                        <td>{{ $holiday->start_date }}</td>
                        <td>{{ $holiday->end_date }}</td>
                        <td>{{ $holiday->description }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('holidays.edit', $holiday) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('holidays.destroy', $holiday) }}" class="d-inline" onsubmit="return confirm('{{ __('Confirm delete holiday?') }}')">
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
            {!! $holidays->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
