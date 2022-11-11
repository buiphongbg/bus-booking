@extends('layouts.master')
@section('title', 'Employees Management')
@section('content')
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Employees Management</a></li>
        </ul>
        <div class="page-header page-header-top">
            <div class="row">
                <div class="col-md-5 col-md-offset-3">
                    <form method="get">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group">
                                    <select class="form-control select-select2" name="location_id">
                                        <option value="">{{ __('Lọc theo khu vực') }}</option>
                                        @if(!empty($locations))
                                            @foreach($locations as $location)
                                                <option value="{{ $location->id }}" @if(request('location_id') == $location->id) selected @endif>{{ $location->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" id="agent-search-box" class="form-control agent-search-box" placeholder="{{ __('Tìm kiếm ...') }}" name="search_key" value="{{ request('search_key') }}">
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
                    <a href="{{ route('agents.create') }}" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i> {{ __('Add employee') }}</a>
                </div>
            </div>

        </div>
        <table id="example-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small text-center">#</th>
                    <th>Code</th>
                    <th>Nickname</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($agents as $agent)
                    <tr>
                        <td class="text-center">{{ $agent->id }}</td>
                        <td>{{ $agent->code }}</td>
                        <td>{{ $agent->nickname }}</td>
                        <td>{{ $agent->name }}</td>
                        <td>{{ $agent->phone }}</td>
                        <td>{{ $agent->location->name ?? '' }}</td>
                        <td>{{ $agent->status_text }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('agents.edit', $agent) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success"><i class="fa fa-pencil"></i></a>
                                <form method="post" action="{{ route('agents.destroy', $agent) }}" class="d-inline" onsubmit="return confirm('Confirm delete employee?')">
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
            {!! $agents->links() !!}
        </div>
    </div>
@stop
