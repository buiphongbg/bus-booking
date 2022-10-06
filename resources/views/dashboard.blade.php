@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')
    @php
        $buttons = [
            [
                'route' => route('booking.create'),
                'title' => __('Create booking'),
                'icon' => 'fa fa-calendar',
                'permissions' => ''
            ],
            [
                'route' => route('booking_management.index'),
                'title' => __('Booking listing'),
                'icon' => 'fa fa-list-alt',
                'permissions' => ''
            ],
            [
                'route' => route('invoices.index'),
                'title' => __('Create booking'),
                'icon' => 'fa fa-calendar',
                'permissions' => ''
            ],
            [
                'route' => route('booking.create'),
                'title' => __('Create booking'),
                'icon' => 'fa fa-calendar',
                'permissions' => ''
            ],
            [
                'route' => route('booking.create'),
                'title' => __('Create booking'),
                'icon' => 'fa fa-calendar',
                'permissions' => ''
            ],
            [
                'route' => route('booking.create'),
                'title' => __('Create booking'),
                'icon' => 'fa fa-calendar',
                'permissions' => ''
            ]
        ];
    @endphp
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Dashboard</a></li>
        </ul>

        <ul class="nav-dash">
            <li>
                <a href="{{ route('booking.create') }}" data-toggle="tooltip" title="{{ __('Create booking') }}" class="animation-fadeIn">
                    <i class="fa fa-calendar"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('booking_management.index') }}" data-toggle="tooltip" title="{{ __('Booking listing') }}" class="animation-fadeIn">
                    <i class="fa fa-list-alt"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('invoices.index') }}" data-toggle="tooltip" title="{{ __('View/Print Form') }}" class="animation-fadeIn">
                    <i class="fa fa-print"></i>
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" data-toggle="tooltip" title="{{ __('Invoices') }}" class="animation-fadeIn">
                    <i class="fa fa-shopping-cart"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('bus_orders.index') }}" data-toggle="tooltip" title="{{ __('Lock/Unlock Bus') }}" class="animation-fadeIn">
                    <i class="fa fa-unlock-alt"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('route_hours.index') }}" data-toggle="tooltip" title="{{ __('Route Hours') }}" class="animation-fadeIn">
                    <i class="fa fa-clock-o"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('holidays.index') }}" data-toggle="tooltip" title="{{ __('Holiday Management') }}" class="animation-fadeIn">
                    <i class="fa fa-gamepad"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('customers.index') }}" data-toggle="tooltip" title="{{ __('Customers Management') }}" class="animation-fadeIn">
                    <i class="fa fa-user"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('reports.index') }}" data-toggle="tooltip" title="{{ __('Report') }}" class="animation-fadeIn">
                    <i class="gi gi-pie_chart"></i>
                </a>
            </li>
            <li>
                <a href="{{ route('settings.restrictions') }}" data-toggle="tooltip" title="{{ __('Restriction') }}" class="animation-fadeIn">
                    <i class="gi gi-ban"></i>
                </a>
            </li>
        </ul>

        <div class="dash-tiles row">
            <div class="col-md-12">
                <div class="dash-tile dash-tile-2x">
                    <div class="dash-tile-header">
                        <div class="dash-tile-options">
                            <div class="input-group date booking-datepicker pickup-date"
                                 style="width: 200px"
                                 data-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                                 data-date-format="dd-mm-yyyy"
                                 data-date-min-date="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                                 data-end-date="{{ !empty($limit_date) ? format_date('d-m-Y', $limit_date) : '' }}"
                            >
                                <input type="text" id="khoihanh-input-datepicker2" name="pickup_date" class="form-control can-check-price-input"
                                       value="{{ \Carbon\Carbon::now()->format('d-m-Y') }}"
                                       onchange="getBookingStatistic()">
                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            </div>
                        </div>
                        <i class="fa fa-bar-chart-o"></i>
                    </div>
                    <div class="dash-tile-content">
                        <div id="booking-statistic">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script>
        let ajaxRequest = null;
        $(document).ready(function () {
            getBookingStatistic();
        });
        function getBookingStatistic() {
            if (ajaxRequest) {
                ajaxRequest.abort();
            }
            ajaxRequest = $.get('{{ route('booking_statistic') }}', {
                date: $('[name=pickup_date]').val()
            }, function (res) {
                if (res.view_content) {
                    $('#booking-statistic').html(res.view_content);
                }
            });
        }
    </script>
@endpush
