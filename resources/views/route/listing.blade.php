
@extends('layouts.master')

@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="{{ route('dashboard') }}"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Route listing') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-6">
                    @if(!empty($parent_route))
                        {{ __('Parent route: :name', ['name' => $parent_route->name]) }}
                    @endif
                </div>
                <div class="col-md-6 text-right">
                    <a href="{{ route('routes.create', ['parent' => $parent_route->id ?? 0]) }}" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> {{ __('Add route') }}</a>
                </div>
            </div>
        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center hidden-xs hidden-sm">#</th>
                    <th>{{ __('From location') }}</th>
                    <th>{{ __('To location') }}</th>
                    <th>{{ __('Timer') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($routes as $route)
                    <tr>
                        <td class="text-center hidden-xs hidden-sm">{{ $route->id }}</td>
                        <td>{{ $route->from_location->name }}</td>
                        <td>{{ $route->to_location->name }}</td>
                        <td>{{ $route->timer }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('routes.edit', $route) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                @if(empty($route->parent))
                                    <a href="{{ route('routes.index', ['parent' => $route->id]) }}" data-toggle="tooltip" title="List child route" class="btn btn-xs btn-info"><i class="fa fa-list"></i></a>
                                @endif
                                <form method="post" action="{{ route('routes.destroy', $route) }}" class="d-inline" onsubmit="return confirm('{{ __('Confirm delete route?') }}')">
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
            {!! $routes->links() !!}
        </div>
    </div>
    <!-- END Page Content -->

<!-- END Inner Container -->
@stop
