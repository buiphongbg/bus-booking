@extends('layouts.master')
@section('title', 'Location Management')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Quản lý chặng dừng') }}</a></li>
        </ul>
        <!-- END Navigation info -->
        <table id="location-datatables" class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th class="cell-small">{{ __('Loc id') }}</th>
                    <th>{{ __('Tên chặng') }}</th>
                    <th>{{ __('Mã chặng') }}</th>
                    <th>{{ __('Main/Sub') }}</th>
                    <th>{{ __('Timer') }}</th>
                    <th>{{ __('Phone 1') }}</th>
                    <th>{{ __('Phone 2') }}</th>
                    <th>{{ __('Địa chỉ') }}</th>
                    <th class="cell-small"></th>
                </tr>
            </thead>
            <tbody>
                <tr class="create-item" data-url="{{ route('locations.store') }}">
                    <td class="text-center">
                        <input type="text" name="loc_id" class="form-control" required/>
                    </td>
                    <td class="text-center">
                        <input type="text" name="name" class="form-control" required/>
                    </td>
                    <td>
                        <input type="text" name="code" class="form-control" required/>
                    </td>
                    <td>
                        <select class="form-control" name="main">
                            <option value="1">Main</option>
                            <option value="0">Sub</option>
                        </select>
                    </td>
                    <td>
                        <input name="timer" class="form-control timer"/>
                    </td>
                    <td>
                        <input name="phone" class="form-control"/>
                    </td>
                    <td>
                        <input name="phone_2" class="form-control"/>
                    </td>
                    <td>
                        <input type="text" name="address" class="form-control"/>
                    </td>
                    <td>
                        <a href="javascript:void(0)" data-toggle="tooltip" title="Add" class="btn btn-xs btn-success" onclick="createLocation()"><i class="fa fa-plus"></i></a>
                    </td>
                </tr>
                @foreach($locations as $location)
                    <tr data-id="{{ $location->id }}">
                        <td class="text-center editable" data-name="loc_id" data-value="{{ $location->loc_id }}">{{ $location->loc_id }}</td>
                        <td class="editable" data-name="name" data-value="{{ $location->name }}">{{ $location->name }}</td>
                        <td class="editable" data-name="code" data-value="{{ $location->code }}">{{ $location->code }}</td>
                        <td class="editable" data-name="main" data-value="{{ $location->main }}">{{ $location->main ? 'Main' : 'Sub' }}</td>
                        <td class="editable" data-name="timer" data-value="{{ $location->timer }}">{{ $location->timer }}</td>
                        <td class="editable" data-name="phone" data-value="{{ $location->phone }}">{{ $location->phone }}</td>
                        <td class="editable" data-name="phone_2" data-value="{{ $location->phone_2 }}">{{ $location->phone_2 }}</td>
                        <td class="editable" data-name="address" data-value="{{ $location->address }}">{{ $location->address }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="javascript:void(0)" data-url="{{ route('locations.update', $location) }}" data-toggle="tooltip" title="Edit" class="btn btn-xs btn-success btn-edit"><i class="fa fa-pencil"></i></a>
                                <a href="javascript:void(0)" data-url="{{ route('locations.destroy', $location) }}" data-toggle="tooltip" title="Delete" class="btn btn-xs btn-danger btn-delete"><i class="fa fa-times"></i></a>
                            </div>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {!! $locations->links() !!}
        </div>
    </div>
@stop
@push('scripts')
    <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
    <script src="{{ asset('js/locations.js?v=1.0.1') }}"></script>
@endpush
