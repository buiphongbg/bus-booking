@extends('layouts.master')
@section('title', 'Restriction Area')
@section('content')
    <!-- Page Content -->
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">{{ __('Restriction Area') }}</a></li>
        </ul>
        <form action="{{ route('settings.update') }}" method="post" class="form-box" id="restrictions-form">
            @csrf
            <h4 class="form-box-header">{{ __('Restriction') }}</h4>
            <div class="form-box-content">
                <h5>{{ __('Booking date') }}</h5>
                <div class="row form-horizontal">
                    <div class="col-md-11 col-md-offset-1"><strong>{{ __('Allow booking') }}</strong></div>
                    <div class="col-md-2 col-md-offset-2">
                        <label class="control-label">{{ __('Number of days ahead') }}</label>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="allow_booking_days_ahead" class="form-control" v-model="allowBookingDaysAhead"/>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-primary btn-sm"
                                v-if="allowBookingDaysAheadUpdate"
                                @click="updateRestriction('allow_booking_days_ahead', $event)">{{ __('Save') }}</button>
                    </div>
                </div>
                <div class="row form-horizontal">
                    <div class="col-md-11 col-md-offset-1"><strong>{{ __('Allow booking UNTIL') }}</strong></div>
                    <div class="col-md-2 col-md-offset-2">
                        <label class="control-label">{{ __('Select a date') }}</label>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group date booking-until-datepicker" data-date="{{ $settings['allow_booking_until'] ?? '' }}" data-date-format="dd-mm-yyyy">
                            <input type="text" name="allow_booking_until" class="form-control" required v-model="allowBookingUntil">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-primary btn-sm"
                                v-if="allowBookingUntilUpdate"
                                @click="updateRestriction('allow_booking_until', $event)">{{ __('Save') }}</button>
                    </div>
                </div>
                <h5>{{ __('Location') }}</h5>
                <div class="row">
                    <div class="col-md-11 col-md-offset-1"><strong>{{ __('Allow ONLY booking FROM this location') }}</strong></div>
                    <div class="col-md-5 col-md-offset-2">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="150" style="vertical-align: middle">{{ __('Select location') }}</th>
                                    <th width="400">
                                        <select class="form-control" name="only_book_from_locations">
                                            @foreach($locations as $location)
                                                <option value="{{ $location->id }}">{{ $location->name }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                    <th width="100"><button type="button" class="btn btn-sm btn-primary" @click="updateRestrictionItem('only_book_from_locations', $event)">{{ __('Add') }}</button></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="fromLocation in bookFromLocations">
                                    <td></td>
                                    <td>@{{ fromLocation.name }}</td>
                                    <td><button type="button" class="btn btn-sm btn-danger" @click="removeRestrictionItem('only_book_from_locations', fromLocation.id)">{{ __('Delete') }}</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-11 col-md-offset-1"><strong>{{ __('ONLY allow this User to book FROM the current location') }}</strong></div>
                    <div class="col-md-5 col-md-offset-2">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th width="150" style="vertical-align: middle">{{ __('Select user') }}</th>
                                <th width="400">
                                    <select class="form-control" name="users_booking_from_location">
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th width="100"><button type="button" class="btn btn-sm btn-primary" @click="updateRestrictionItem('users_booking_from_location', $event)">{{ __('Add') }}</button></th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr v-for="user in usersBookFromLocation">
                                    <td></td>
                                    <td>@{{ user.name }}</td>
                                    <td><button type="button" class="btn btn-sm btn-danger" @click="removeRestrictionItem('users_booking_from_location', user.id)">
                                        {{ __('Delete') }}</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <h5>{{ __('Holidays') }}</h5>
                <div class="row">
                    <div class="col-md-11 col-md-offset-1"><strong>{{ __('Allow this Role to change holiday tickets') }}</strong></div>
                    <div class="col-md-5 col-md-offset-2">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th width="150" style="vertical-align: middle">{{ __('Select a role') }}</th>
                                <th width="400">
                                    <select class="form-control" name="allow_change_holiday_ticket_roles">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </th>
                                <th width="100"><button type="button" class="btn btn-sm btn-primary" @click="updateRestrictionItem('allow_change_holiday_ticket_roles', $event)">{{ __('Add') }}</button></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="allowRole in changeHolidayTicketRoles">
                                <td></td>
                                <td>@{{ allowRole }}</td>
                                <td><button type="button" class="btn btn-sm btn-danger" @click="removeRestrictionItem('allow_change_holiday_ticket_roles', allowRole)">{{ __('Delete') }}</button></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </form>
    </div>
@stop
@push('scripts')
    <script>
        const SETTINGS = JSON.parse(atob('{{ base64_encode(json_encode($settings)) }}'));
        const BookFromLocations = JSON.parse(atob('{{ base64_encode(json_encode($bookFromLocations)) }}'));
        const UsersBookFromLocation = JSON.parse(atob('{{ base64_encode(json_encode($usersBookFromLocation)) }}'));
    </script>
    <script src="https://unpkg.com/vue@3"></script>
    <script src="{{ asset('js/setting_restrictions.js?v=1.0.3') }}"></script>
@endpush
