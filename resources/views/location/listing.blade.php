
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="index.html"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Branch Listing</a></li>
        </ul>
        <!-- END Navigation info -->

        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small"></th>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th><i class="fa fa-user"></i> Location</th>
                    <th class="hidden-xs hidden-sm hidden-md"><i class="fa fa-envelope-o"></i> Address</th>
                    <th><i class="fa fa-bolt"></i> Phone Number</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branches as $item)
                    <tr>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="javascript:void(0)" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <a href="javascript:void(0)" data-toggle="tooltip" title="Delete" class="btn btn-xs btn-danger"><i class="fa fa-times"></i></a>
                            </div>
                        </td>
                        <td class="text-center hidden-xs hidden-sm">{{ $item->id }}</td>
                        <td><a href="javascript:void(0)">{{ $item->location }}</a></td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->address }}</td>
                        <td class="hidden-xs hidden-sm hidden-md">{{ $item->phone }}</td>
                    </tr>
                @endforeach
                
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {!! $branches->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop