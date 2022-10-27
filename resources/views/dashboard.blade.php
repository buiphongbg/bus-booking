@extends('layouts.master')
@section('title', 'Dashboard')
@section('content')
    @php
        $buttons = [
            [
                'route' => route('booking.create'),
                'title' => __('Create booking'),
                'icon' => 'fa fa-calendar',
                'permissions' => 'booking.create'
            ],
            [
                'route' => route('booking_management.index'),
                'title' => __('Booking listing'),
                'icon' => 'fa fa-list-alt',
                'permissions' => 'booking_management.index'
            ],
            [
                'route' => route('booking'),
                'title' => __('View/Print Form'),
                'icon' => 'fa fa-print',
                'permissions' => 'booking.index'
            ],
            [
                'route' => route('invoices.index'),
                'title' => __('Invoices'),
                'icon' => 'fa fa-shopping-cart',
                'permissions' => 'invoices.index'
            ],
            [
                'route' => route('bus_orders.index'),
                'title' => __('Lock/Unlock Bus'),
                'icon' => 'fa fa-unlock-alt',
                'permissions' => 'bus_orders.index'
            ],
            [
                'route' => route('route_hours.index'),
                'title' => __('Route Hours'),
                'icon' => 'fa fa-clock-o',
                'permissions' => 'route_hours'
            ],
            [
                'route' => route('holidays.index'),
                'title' => __('Holiday Management'),
                'icon' => 'fa fa-gamepad',
                'permissions' => 'holidays.index'
            ],
            [
                'route' => route('customers.index'),
                'title' => __('Customers Management'),
                'icon' => 'fa fa-user',
                'permissions' => 'customers.index'
            ],
            [
                'route' => route('reports.index'),
                'title' => __('Report'),
                'icon' => 'gi gi-pie_chart',
                'permissions' => 'reports.index'
            ],
            [
                'route' => route('settings.restrictions'),
                'title' => __('Restriction'),
                'icon' => 'gi gi-ban',
                'permissions' => 'settings.restrictions'
            ]
        ];
    @endphp
    <div id="page-content">
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Dashboard</a></li>
        </ul>

        <ul class="nav-dash">
            @foreach($buttons as $button)
                @if(empty($button['permissions']) || auth()->user()->canany($button['permissions']))
                    <li>
                        <a href="{{ $button['route'] }}" data-toggle="tooltip" title="{{ $button['title'] }}" class="animation-fadeIn">
                            <i class="{{ $button['icon'] }}"></i>
                        </a>
                    </li>
                @endif
            @endforeach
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

        function toggleBusOrders(routeId, elm) {
            $(elm).find('i.fa').toggleClass('fa-minus fa-plus')
            $('.bus-order-' + routeId).toggleClass('hidden');
        }
    </script>
@endpush
