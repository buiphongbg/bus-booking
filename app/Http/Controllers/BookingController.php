<?php

namespace App\Http\Controllers;


use App\Http\Requests\BookSeatRequest;
use App\Http\Requests\CheckPriceRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\ConfirmPaymentRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Http\Requests\LoadSeatLayoutRequest;
use App\Models\Agent;
use App\Models\BusType;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\RoutePrice;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index()
    {

    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create()
    {
        $user = Auth::user();
        $busTypes = BusType::all();
        $from_locations = $this->bookingService->getFromLocations();
        $agents = Agent::all();

        return view('booking.create', compact('user', 'busTypes', 'from_locations', 'agents'));
    }

    public function createStep1Post(GetBookingOrderRequest $request): array
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        if ($pickup_date < Carbon::now()->toDateString()) {
            return [
                'success' => false,
                'message' => __('Ngày đón không đúng, không thể chọn ngày quá khứ.')
            ];
        }

        $bus_type = BusType::find($request->bus_type_id);
        if (!empty($bus_type)) {
            if (!empty($request->input('agent_code'))) {
                /** @var Agent $agent */
                $agent = Agent::where('code', $request->agent_code)->first();
                session(['booking_agent_id' => $agent->id]);
            }

            [$order_route_hours, $bus_orders, $error] = $this->bookingService->getOrder($request);
            if (!empty($error)) {
                return [
                    'success' => false,
                    'message' => $bus_orders['error']
                ];
            }
            $seats_layout = $this->bookingService->getSeatsLayout($bus_type);
            if (empty($seats_layout)) {
                return [
                    'success' => false,
                    'message' => __('Lại xe không được hỗ trợ. Không tìm thấy danh sách ghế ngồi.')
                ];
            }

            return [
                'list_bus' => View::make('booking.list_bus', compact('bus_orders', 'order_route_hours'))->render(),
                'booking_code' => $bus_orders->first()->booking_code
            ];
        }
        return [
            'success' => false,
            'message' => __('invalid_data')
        ];
    }

    public function loadSeatLayout(LoadSeatLayoutRequest $request): array
    {
        /** @var ListBusOrder $bus_order */
        $bus_order = ListBusOrder::where('code', $request->booking_code)->first();
        $seats_layout = $this->bookingService->getSeatsLayout($bus_order->bus_type);
        $booked_seats = $this->bookingService->getBookedSeatsForOrder($bus_order, $request->route_hour_id, $request->start_time);
        $view = View::make('booking.bus_seats_form', compact(
            'seats_layout', 'bus_order', 'booked_seats'));

        return [
            'html' => $view->render(),
            'booking_code' => $request->booking_code
        ];
    }

    public function bookSeat(BookSeatRequest $request): array
    {
        $result = $this->bookingService->bookSeat($request);
        if ($result['success']) {
            return [
                'success' => true,
                'id' => $result['id']
            ];
        } else {
            return [
                'success' => false,
                'message' => $result['message']
            ];
        }
    }

    public function cancelBooking($id): array
    {
        if (!empty($id)) {
            $result = $this->bookingService->cancelBooking($id);
            if ($result['success']) {
                return [
                    'success' => true,
                ];
            } else {
                return [
                    'success' => false,
                    'message' => $result['message']
                ];
            }
        } else {
            return [
                'success' => false,
                'message' => __('Missing param')
            ];
        }
    }

    public function confirm(ConfirmBookingRequest $request)
    {
        $result = $this->bookingService->confirmBooking($request);

        if ($result['success']) {
            return [
                'success' => true
            ];
        } else {
            return [
                'success' => false,
                'message' => $result['message']
            ];
        }
    }

    public function confirmPayment(ConfirmPaymentRequest $request): array
    {
        $result = $this->bookingService->confirmPayment($request);

        if ($result['success']) {
            return [
                'success' => true,
                'summary_url' => route('booking.summary', ['order_code' => $result['order_code'], 'customer_id' => $result['customer_id']])
            ];
        } else {
            return [
                'success' => false,
                'message' => $result['message']
            ];
        }
    }

    public function checkPrice(CheckPriceRequest $request): array
    {
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        $route_hour_ids = explode('|', $request->route_hour_id);
        $apply_prices = [];
        foreach ($route_hour_ids as $route_hour_id) {
            /** @var RoutePrice $price */
            $price = $this->bookingService->getPriceForBookingByRouteHour($route_hour_id, $pickup_date, $request->bus_type_id);
            if (!empty($price->apply_price)) {
                $apply_prices[] = $price->apply_price;
            }
        }
        return [
            'success' => true,
            'price' => implode(' - ', $apply_prices),
            'formatted_price' => implode(' - ', array_map(function ($item) {
                return number_format($item);
            }, $apply_prices))
        ];
    }

    public function changeAgent(Request $request): bool
    {
        if (!empty($request->input('agent_id'))) {
            session(['booking_agent_id' => $request->input('agent_id')]);
        }
        return true;
    }

    public function summary(Request $request)
    {
        [$bus_order, $order_details] = $this->bookingService->getBookingInfo($request->input('order_code'), $request->input('customer_id'));
        $customer = $order_details->first()->customer;
        return view('booking.summary', compact('bus_order', 'order_details', 'customer'));
    }

    public function getSeatInfo(Request $request): array
    {
        $bus_order = ListBusOrder::where('code', $request->order_code)->first();
        $seat_info = $this->bookingService->checkSeatInfo($bus_order, $request->seat_ids);
        return [
            'success' => true,
            'seat_info' => $seat_info
        ];
    }

    public function getToLocations(Request $request)
    {
        return $this->bookingService->getToLocations($request->input('from_location_id', 0));
    }
}
