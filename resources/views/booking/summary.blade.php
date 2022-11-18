@php
/**
 * @var \App\Models\BusOrderDetail[] $order_details
 * @var \App\Models\CustomerBookDetail $customer_book
 * @var \App\Models\Route $route
 */
@endphp
@extends('layouts.master')
@section('title', 'Booking Bill')
@section('content')
    @inject('routeService', 'App\Services\RouteService')
    <style>
        #thermal-invoice {
            display: none;
        }
        @media print {
            header, footer, #nav-info, .invoice-buttons {
                display: none;
            }
            #booking-invoice {
                display: none;
            }
            #booking-invoice table, #booking-invoice table th, #booking-invoice table td {
                border: 1px solid #ddd;
            }
            #booking-invoice .row:after {
                content: '';
                display: table;
                clear: both;
            }
            #booking-invoice .col-md-6 {
                width: 50%;
                float: left;
            }
            #thermal-invoice {
                display: block;
                max-width: 400px;
                font-size: 14px;
            }
            #thermal-invoice table tr td:first-child {
                padding-right: 15px;
            }
        }
    </style>
    <div id="page-content">
        <!-- Navigation info -->
        <ul id="nav-info" class="clearfix">
            <li><a href="/"><i class="fa fa-home"></i></a></li>
            <li class="active"><a href="">Hóa đơn đặt chỗ</a></li>
        </ul>
        <!-- END Navigation info -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div id="booking-invoice" class="row">
            <div class="col-md-8 col-md-offset-2">
                <!-- Invoice Tile -->
                <div class="dash-tile dash-tile-dark no-opacity remove-margin">
                    <!-- Content -->
                    <div class="dash-tile-content">
                        <div class="dash-tile-content-inner-fluid dash-tile-content-light">
                            <!-- Addresses -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div><strong>{{ __('Số hóa đơn') }}: </strong>{{ $customer_book->code }}</div>
                                    <div><strong>{{ __('Thông tin khách hàng') }}:</strong></div>
                                    <div><strong>{{ __('Họ tên') }}: </strong>{{ $customer->name }}</div>
                                    <div><strong>{{ __('Email') }}: </strong>{{ $customer->email }}</div>
                                    <div><strong>{{ __('Điện thoại') }}: </strong>{{ $customer->phone }}</div>
                                </div>
                                <div class="col-md-5 col-md-offset-1">
                                    <div><strong>{{ __('Thông tin chuyến xe') }}:</strong></div>
                                    <div><strong>{{ __('Tuyến') }}: </strong>{{ !empty($bus_route) ? $routeService->getRouteName($bus_route) : '' }}</div>
                                    <div><strong>{{ __('Ngày khởi hành') }}: </strong>{{ !empty($customer_book->start_time) ? date('H:i d/m/Y', strtotime($customer_book->start_time)) : '' }}</div>
                                    <div><strong>{{ __('Score(s)') }}: {{ $customer_book->score }}</strong></div>
                                </div>
                            </div>
                            <!-- END Addresses -->
                            @php
                                $free_ticket = $order_details->where('price', 0)->where('seat_status', 'complete')->count()
                            @endphp
                            @if($free_ticket > 0)
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <h4 class="text-success">{{ __('Chúc mừng quí khách đã nhận được :free_ticket vé miễn phí!', ['free_ticket' => $free_ticket]) }}</h4>
                                    </div>
                                </div>
                            @endif
                            <!-- Product Table -->
                            <table class="table table-borderless table-hover">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th>{{ __('Tuyến') }}</th>
                                            <th>{{ __('Loại xe') }}</th>
                                            <th>{{ __('Số xe') }}</th>
                                            <th>{{ __('Ngày khời hành') }}</th>
                                            <th>{{ __('Số ghế') }}</th>
                                            <th>{{ __('Giá') }}</th>
                                            <th>{{ __('Thời gian đón') }}</th>
                                            <th>{{ __('By Agent') }}</th>
                                            <th>{{ __('Time') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $oldPrice = 0;
                                            $newPrice = 0;
                                        @endphp
                                        @foreach($order_details as $index => $order_detail)
                                            @if(!empty($order_detail->change_from))
                                                @php
                                                    $oldPrice += $order_detail->change_from->price;
                                                    $newPrice += $order_detail->price;
                                                @endphp
                                                <tr class="danger">
                                                    <td>{{ $index + 1 }}</td>
                                                    <th>-</th>
                                                    <td>{{ $routeService->getRouteNameForOrder($order_detail->change_from) }}</td>
                                                    <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                    <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                    <td>{{ format_date('d/m/Y', $order_detail->change_from->bus_order->date_to_start) }}</td>
                                                    <td>{{ $order_detail->change_from->seat_id }}</td>
                                                    <td>{{ number_format($order_detail->change_from->price) }}</td>
                                                    <td>{{ $order_detail->change_from->time_to_start }}</td>
                                                    <td>{{ $order_detail->change_from->by_agent->name ?? '' }}</td>
                                                    <td>{{ format_date('H:i d/m/Y', $order_detail->last_action_time) }}</td>
                                                </tr>
                                                <tr class="success">
                                                    <td></td>
                                                    <th>+</th>
                                                    <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                    <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                    <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                    <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                    <td>{{ $order_detail->seat_id }}</td>
                                                    <td>{{ number_format($order_detail->price) }}</td>
                                                    <td>{{ $order_detail->time_to_start }}</td>
                                                    <td>{{ $order_detail->by_agent->name ?? '' }}</td>
                                                    <td>{{ format_date('H:i d/m/Y', $order_detail->last_action_time) }}</td>
                                                </tr>
                                            @else
                                                @if(!empty($order_detail->change_price_to))
                                                    <tr class="{{ $order_detail->seat_status == 'complete' ? 'success' : 'danger' }}">
                                                        <td>{{ $index + 1 }}</td>
                                                        <th></th>
                                                        <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                        <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                        <td>{{ $order_detail->seat_id }}</td>
                                                        <td>
                                                            {{ number_format($order_detail->price) }}
                                                        </td>
                                                        <td>{{ $order_detail->time_to_start }}</td>
                                                        <td>{{ $order_detail->create_agent->name ?? '' }}</td>
                                                        <td>{{ format_date('H:i d/m/Y', $order_detail->created_at) }}</td>
                                                    </tr>
                                                    <tr class="{{ $order_detail->seat_status == 'complete' ? 'success' : 'danger' }}">
                                                        <td></td>
                                                        <th></th>
                                                        <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                        <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                        <td>{{ $order_detail->seat_id }}</td>
                                                        <td>
                                                            {{ number_format(-1 * $order_detail->rollback_price) }}
                                                        </td>
                                                        <td>{{ $order_detail->time_to_start }}</td>
                                                        <td>{{ $order_detail->by_agent->name ?? '' }}</td>
                                                        <td>{{ format_date('H:i d/m/Y', $order_detail->last_action_time) }}</td>
                                                    </tr>
                                                @elseif(!empty($order_detail->change_price_from))
                                                    <tr class="danger">
                                                        <td>{{ $index + 1 }}</td>
                                                        <th></th>
                                                        <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                        <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                        <td>{{ $order_detail->seat_id }}</td>
                                                        <td>
                                                            {{ number_format($order_detail->price - ($order_detail->change_price_from->price - $order_detail->change_price_from->rollback_price)) }}
                                                        </td>
                                                        <td>{{ $order_detail->time_to_start }}</td>
                                                        <td>{{ $order_detail->create_agent->name ?? '' }}</td>
                                                        <td>{{ format_date('H:i d/m/Y', $order_detail->created_at) }}</td>
                                                    </tr>
                                                    <tr class="{{ $order_detail->seat_status == 'complete' ? 'success' : 'danger' }}">
                                                        <td></td>
                                                        <th></th>
                                                        <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                        <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                        <td>{{ $order_detail->seat_id }}</td>
                                                        <td>
                                                            {{ number_format($order_detail->price) }}
                                                        </td>
                                                        <td>{{ $order_detail->time_to_start }}</td>
                                                        <td></td>
                                                        <td>{{ format_date('H:i d/m/Y', $order_detail->last_booked_at) }}</td>
                                                    </tr>
                                                    @if($order_detail->seat_status == 'cancelled')
                                                        <tr class="danger">
                                                            <td></td>
                                                            <th></th>
                                                            <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                            <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                            <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                            <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                            <td>{{ $order_detail->seat_id }}</td>
                                                            <td>
                                                                {{ number_format(-1 * $order_detail->price) }}
                                                            </td>
                                                            <td>{{ $order_detail->time_to_start }}</td>
                                                            <td>{{ $order_detail->canceled_agent->name ?? '' }}</td>
                                                            <td>{{ format_date('H:i d/m/Y', $order_detail->cancelled_at) }}</td>
                                                        </tr>
                                                    @endif
                                                @else
                                                    <tr class="{{ $order_detail->seat_status == 'complete' ? 'success' : 'danger' }}">
                                                        <td>{{ $index + 1 }}</td>
                                                        <th></th>
                                                        <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                        <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                        <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                        <td>{{ $order_detail->seat_id }}</td>
                                                        <td>
                                                            {{ number_format($order_detail->price) }}
                                                        </td>
                                                        <td>{{ $order_detail->time_to_start }}</td>
                                                        <td>{{ $order_detail->create_agent->name ?? '' }}</td>
                                                        <td>{{ format_date('H:i d/m/Y', $order_detail->created_at) }}</td>
                                                    </tr>
                                                    @if($order_detail->seat_status == 'cancelled')
                                                        <tr class="danger">
                                                            <td></td>
                                                            <th></th>
                                                            <td>{{ $routeService->getRouteNameForOrder($order_detail) }}</td>
                                                            <td>{{ $order_detail->bus_order->bus_type->name }}</td>
                                                            <td>{{ $order_detail->bus_order->bus_index ?? '' }}</td>
                                                            <td>{{ format_date('d/m/Y', $order_detail->bus_order->date_to_start) }}</td>
                                                            <td>{{ $order_detail->seat_id }}</td>
                                                            <td>
                                                                {{ number_format(-1 * $order_detail->rollback_price) }}
                                                            </td>
                                                            <td>{{ $order_detail->time_to_start }}</td>
                                                            <td>{{ $order_detail->canceled_agent->name ?? '' }}</td>
                                                            <td>{{ format_date('H:i d/m/Y', $order_detail->cancelled_at) }}</td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endif
                                        @endforeach
                                        @if($customer_book->surcharge_price != 0)
                                            <tr class="underline">
                                                <td></td>
                                                <td></td>
                                                <td colspan="5"><strong>{{ __('Phụ thu') }}</strong></td>
                                                <td>{{ number_format($customer_book->surcharge_price) }}</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endif
                                        @if($customer_book->return_price > 0)
                                            <tr class="underline text-danger">
                                                <td></td>
                                                <td></td>
                                                <td colspan="5"><strong>{{ __('Hoàn trả') }}</strong></td>
                                                <td>-{{ number_format($customer_book->return_price) }}</td>
                                                <td colspan="3"></td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td></td>
                                            <td></td>
                                            <td colspan="5"><strong>{{ __('Tổng tiền') }}</strong></td>
                                            <td>{{ number_format($customer_book->total_price) }}</td>
                                            <td colspan="3"></td>
                                        </tr>
                                    </tbody>
                            </table>
                            <div class="text-right invoice-buttons">
                                <input type="hidden" name="email" value="{{ $customer->email }}"/>
                                <input type="hidden" name="invoice_code" value="{{ $customer_book->code }}"/>
                                <a href="javascript:" class="btn btn-sm btn-primary" onclick="sendETicket()">{{ __('Gửi E-Ticket') }}</a>
                                <a href="javascript:window.print();" class="btn btn-sm btn-default">{{ __('In vé') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="thermal-invoice">
            @php
                $pCode = $customer_book->route->from_location->loc_id . $customer_book->route->to_location->loc_id .
                    'k' . ($order_details->where('seat_status', 'complete')->sum('price') / 10000);
            @endphp
            <table>
                <tr>
                    <td class="text-center" colspan="2" style="font-size: 20px; text-transform: uppercase;">
                        @if($logo)
                            <img src="{{ $logo }}" height="30" style="float: left;"/>
                         @endif
                        Công ty {{ $companyName }}
                    </td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2" style="font-size: 13px">ĐC (Addr.): {{ $customer_book->route->from_location->address }}</td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2" style="font-size: 13px">ĐT (Phone No.): {{ $customer_book->route->from_location->contact_phones }} <span style="margin-left: 15px">Hotline: {{ $hotline }}</span></td>
                </tr>
                <tr>
                    <td class="text-center" colspan="2" style="font-weight: bold; font-size: 18px">{{ __('Phiếu Đặt Chỗ') }}</td>
                </tr>
                <tr>
                    <td class="text-right" colspan="2" style="font-size: 13px;">{{ date('d/m/Y - H:i:s') }}</td>
                </tr>
                <tr>
                    <td>{{ __('Mã số (code):') }}</td>
                    <td>{{ $customer_book->code }}</td>
                </tr>
                <tr>
                    <td>{{ __('Tuyến đường (Route):') }}</td>
                    <td>{{ $routeService->getRouteNameForOrder($order_details->first()) }}</td>
                </tr>
                <tr>
                    <td>{{ __("Tên khách (Customer's Name:") }}</td>
                    <td>{{ $customer->name }}</td>
                </tr>
                <tr>
                    <td>{{ __('Số ĐT (Phone No.):') }}</td>
                    <td>{{ $customer->phone }}</td>
                </tr>
                <tr>
                    <td>{{ __('Số ghế/giường (Seat/Berth No.):') }}</td>
                    <td>
                        {{ implode(', ', $order_details->where('seat_status', 'complete')->pluck('seat_id')->toArray()) }}
                    </td>
                </tr>
                <tr>
                    <td>{{ __('Xe số (Bus #, Bus Type)') }}</td>
                    <td>{{ 'Bus ' . $customer_book->bus_order->bus_index }} ({{ $customer_book->bus_order->bus_type->name }})</td>
                </tr>
                <tr>
                    <td>{{ __('Ngày khởi hành (Dep. date):') }}</td>
                    <td>{{ !empty($customer_book->start_time) ? date('d/m/Y', strtotime($customer_book->start_time)) : '' }}</td>
                </tr>
                <tr>
                    <td>{{ __('Giờ khởi hành (Dep. time):') }}</td>
                    <td>{{ !empty($customer_book->start_time) ? date('H:i', strtotime($customer_book->start_time)) : '' }}</td>
                </tr>
                <tr>
                    <td>{{ __('Mã PCode') }}</td>
                    <td>{{ $pCode }}</td>
                </tr>
                <tr>
                    <td>{{ __('Nhân viên bán vé') }}</td>
                    <td>{{ $order_details->first()->by_agent->nickname ?? '' }}</td>
                </tr>
            </table>
            <div style="height: 1px; border-top: 1px dashed #000; margin: 10px 0 5px;"></div>
            <div class="text-center">
                {{ __('Quý khách vui lòng đến trước giờ khởi hành: 15 phút.') }}<br>
                {{ __('(Please come 15 minutes before departure time)') }}
            </div>
            <div>
                * Lưu ý (Notice):<br>
                - Ngày thường: Hủy và đổi vé trước 1 ngày.<br>
                (On normal days, change/cancelation must be requested 1 day prior to the departure date).<br>
                - Ngày lễ: Hủy vé mất 20% và trước 4 ngày.<br>
                (On the Holidays, cancelation will be charged 20% for each ticket and must be requested 4 days prior the departure date.)
            </div>
        </div>
    </div>
@stop
@push('scripts')
    <script src="{{ asset('js/invoice.js?v=1.0.2') }}"></script>
@endpush
