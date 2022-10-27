<?php

namespace App\Http\Controllers;


use App\Http\Requests\BookSeatRequest;
use App\Http\Requests\CancelConfirmedBookingRequest;
use App\Http\Requests\CheckPriceRequest;
use App\Http\Requests\CheckSeatInfoRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Http\Requests\LoadSeatLayoutRequest;
use App\Http\Requests\UpdateSeatNoteRequest;
use App\Jobs\SendBookingInvoiceMail;
use App\Models\Agent;
use App\Models\BusOrderDetail;
use App\Models\BusType;
use App\Models\Bus;
use App\Models\BusAssign;
use App\Models\BusDriver;
use App\Models\CustomerBookDetail;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\RouteHour;
use App\Models\User;
use App\Services\BookingService;
use App\Services\RouteService;
use App\Services\SettingService;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    protected RouteService $routeService;
    protected SettingService $settingService;
    protected BookingService $bookingService;

    public function __construct(RouteService $routeService,
                                SettingService $settingService,
                                BookingService $bookingService)
    {
        $this->routeService = $routeService;
        $this->settingService = $settingService;
        $this->bookingService = $bookingService;
    }

    public function viewBusForm(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $busTypes = $this->bookingService->getAllBusTypes();
        $from_locations = $this->bookingService->getFromLocations();
        $seats_layout = $this->_getBusSeatsLayout();
        $seat_colors = $this->settingService->getSetting('seat_color');
        $bus_orders = [];
        $error = '';

        if (!empty($request->input('from_id')) && !$this->bookingService->fromLocationIsValid($request->input('from_id'))) {
            $error = __('Nơi đi không đúng, vui lòng kiểm tra lại');
        } else {
            if (!empty($request->input())) {
                $route_hour_ids = explode('|', $request->input('route_hour_id'));
                $parent_hours = $this->bookingService->getParentRouteHourByIds($route_hour_ids);
                try {
                    $start_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
                } catch (InvalidFormatException $exception) {
                    return redirect()->back()->withInput()->withErrors(__('Vui lòng chọn nhập dữ liệu ngày đi'));
                }

                if (empty($parent_hours) || $parent_hours->count() == 0) {
                    $error = __('Thông tin thời gian chuyến xe không đúng, vui lòng kiểm tra lại route-hours');
                }

                $booking_order_request = new GetBookingOrderRequest([
                    'from_id' => $request->input('from_id', 0),
                    'to_id' => $request->input('to_id', 0),
                    'bus_type_id' => $request->input('bus_type_id', 0),
                    'pickup_date' => $request->input('pickup_date', ''),
                    'route_hour_id' => $request->input('route_hour_id', 0)
                ]);
                // Check to create new ListBusOrder item
                $this->bookingService->getOrder($booking_order_request, 0);

                $bus_orders = ListBusOrder::with(['bus_type', 'available_order_details', 'available_order_details.customer_book',
                        'available_order_details.customer_book.customer', 'available_order_details.route',
                        'available_order_details.route.from_location', 'available_order_details.route.to_location'
                    ])
                    ->whereIn('route_hour_id', $parent_hours->pluck('id')->toArray())
                    ->where('date_to_start', $start_date)->get();
            }
        }

        return view('booking.view_print_form', compact('user', 'busTypes', 'from_locations',
            'bus_orders', 'seats_layout', 'seat_colors', 'error'));
    }

    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $busTypes = BusType::where('status', 1)->get();
        $from_locations = $this->bookingService->getFromLocations();
        $agents = Agent::all();
        $seat_colors = $this->settingService->getSetting('seat_color');
        $floating_banner = $this->settingService->getSetting('floating_banner');
        $limit_date = $this->bookingService->getLimitBookingDate();
        $holidays = $this->bookingService->getHolidayDates();

        $preload_data = [
            'from_id' => 0,
            'to_id' => 0,
            'pickup_date' => '',
            'bus_type_id' => 0,
            'start_hour' => '',
            'agent_code' => '',
            'bus_code' => ''
        ];
        $route_hours = [];
        if (!empty($request->session()->get('booking_id')) && !empty($request->session()->get('agent_code'))) {
            /** @var BusOrderDetail $booking_detail */
            $booking_detail = BusOrderDetail::find($request->session()->get('booking_id'));

            $preload_data = [
                'from_id' => $booking_detail->start_location_id,
                'to_id' => $booking_detail->route->to,
                'pickup_date' => !empty($booking_detail->bus_order->date_to_start) ?
                    Carbon::parse($booking_detail->bus_order->date_to_start)->format('d-m-Y') : '',
                'bus_type_id' => $booking_detail->bus_order->bus_type_id,
                'start_hour' => $booking_detail->time_to_start,
                'agent_code' => $request->session()->get('agent_code'),
                'bus_code' => $booking_detail->bus_order->code
            ];

            $route_hours = $this->routeService->getRouteHours(
                $booking_detail->start_location_id,
                $booking_detail->route->to,
                $booking_detail->bus_order->bus_type_id,
                $booking_detail->bus_order->date_to_start
            );
        }

        return view('booking.create', compact('user', 'busTypes', 'from_locations', 'agents',
            'seat_colors', 'floating_banner', 'limit_date', 'preload_data', 'route_hours', 'holidays'));
    }

    public function createStep1Post(GetBookingOrderRequest $request): array
    {
        if (!$this->bookingService->validateStartDate($request->pickup_date)) {
            return [
                'success' => false,
                'message' => __('Ngày đón không phù hợp, không thể đặt xe muộn hơn ngày ' .
                    Carbon::parse($this->bookingService->getLimitBookingDate())->format('d-m-Y'))
            ];
        }
        $pickup_date = Carbon::createFromFormat('d-m-Y', $request->pickup_date)->toDateString();
        if ($pickup_date < Carbon::now()->toDateString()) {
            return [
                'success' => false,
                'message' => __('Ngày đón không đúng, không thể chọn ngày quá khứ.')
            ];
        }
        /** @var RouteHour $route_hour */
        $route_hour = RouteHour::find($request->route_hour_id);
        if ($pickup_date . ' ' . $route_hour->hour < $this->bookingService->getLimitBookingTime()) {
            return [
                'success' => false,
                'message' => __('Chọn Ngày / Giờ không hợp lệ.')
            ];
        }

        if (!$this->bookingService->fromLocationIsValid($request->from_id)) {
            return [
                'success' => false,
                'message' => __('Nơi đi không đúng, vui lòng kiểm tra lại.')
            ];
        }

        $bus_type = BusType::find($request->bus_type_id);
        if (!empty($bus_type)) {
            if (!empty($request->input('agent_code'))) {
                /** @var Agent $agent */
                $agent = Agent::where('code', $request->agent_code)->first();
                if (empty($agent)) {
                    return [
                        'success' => false,
                        'message' => __('Mã nhân viên không đúng, vui lòng kiểm tra lại.')
                    ];
                } elseif ($agent->status != Agent::STATUS_ACTIVE) {
                    return [
                        'success' => false,
                        'message' => __('Mã nhân viên tạm ngừng hoạt động. Liên hệ quản lý.')
                    ];
                }
                session(['booking_agent_id' => $agent->id]);
                session(['booking_agent_code' => $agent->code]);

                [$order_route_hours, $bus_orders, $error] = $this->bookingService->getOrder($request, $agent->id);
                if (!empty($error)) {
                    return [
                        'success' => false,
                        'message' => $bus_orders['error']
                    ];
                }

                if (empty($bus_orders) || $bus_orders->count() == 0) {
                    return [
                        'success' => false,
                        'message' => __('Không có xe nào cho chuyến này')
                    ];
                }

                return [
                    'list_bus' => View::make('booking.list_bus', compact('bus_orders', 'order_route_hours'))->render(),
                    'booking_code' => $bus_orders->first()->booking_code
                ];
            } else {
                return [
                    'success' => false,
                    'message' => __('Thiếu thông tin nhân viên đặt vé')
                ];
            }
        }
        return [
            'success' => false,
            'message' => __('invalid_data')
        ];
    }

    public function loadSeatLayout(LoadSeatLayoutRequest $request): array
    {
        /** @var ListBusOrder $bus_order */
        $bus_order = ListBusOrder::where('code', $request->booking_code)
            ->with('route', 'route.from_location', 'route.to_location')->first();

        $layout_config = $bus_order->bus_type->layout_config;
        $booked_seats = $this->bookingService->getBookedSeatsForOrder($bus_order, $request->route_hour_id);
        $agent_id = session('booking_agent_id');
        $view = View::make('booking.bus_seats_form', compact(
            'layout_config', 'bus_order', 'booked_seats', 'agent_id'));

        $current_booking_code = $this->_getCurrentBookingId($request->booking_code);

        $customer = null;

        return [
            'html' => $view->render(),
            'booking_code' => $request->booking_code,
            'booking_id' => $current_booking_code,
            'customer' => $customer ?? null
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
            $request = new CancelConfirmedBookingRequest([
                'agent_code' => session('booking_agent_code'),
                'validate_owner' => true
            ]);
            $result = $this->bookingService->cancelBooking($id, $request);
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
            if ($result['status'] == 'complete') {
                $summary_url = route('booking.summary', ['booking_code' => $result['booking_code']]);
            }
            return [
                'success' => true,
                'booking_code' => $result['booking_code'] ?? '',
                'summary_url' => $summary_url ?? ''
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
        $route_hour_ids = explode('|', $request->route_hour_id);
        $route_hours = RouteHour::whereIn('id', $route_hour_ids)->where('bus_type_id', $request->bus_type_id)->get();
        $apply_prices = $route_hours->map(function ($route_hour) {
            /** @var RouteHour $route_hour */
            return $route_hour->price;
        })->toArray();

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

    public function updateSeatNote(UpdateSeatNoteRequest $request): array
    {
        $note = strip_tags(html_entity_decode($request->note));
        if (Str::length($note) > 100) {
            return [
                'success' => false,
                'message' => __('Ghi chú không được quá 100 ký tự. Ghi chú chưa được lưu!')
            ];
        }
        BusOrderDetail::where('id', $request->book_id)->update([
            'note' => strip_tags(html_entity_decode($request->note)),
            'last_updated_by' => session('booking_agent_id')
        ]);
        return [
            'success' => true,
            'message' => ''
        ];
    }

    public function summary(Request $request)
    {
        [$bus_route, $order_details, $customer, $customer_book] = $this->bookingService->getBookingInfo($request->input('booking_code'));
        $change_seats = $order_details->whereNotNull('change_from')->count();
        if (!empty($change_seats)) {
            $item_ids = $order_details->pluck('id')->toArray();
            $order_details = $order_details->filter(function ($order_detail) use ($item_ids) {
                return $order_detail->change_to_id == 0 || !in_array($order_detail->change_to_id, $item_ids);
            });
        }
        return view('booking.summary', compact('bus_route', 'order_details', 'customer',
            'customer_book', 'change_seats'));
    }

    public function sendETicket(Request $request): array
    {
        $customer_book = CustomerBookDetail::where('code', $request->input('invoice_code'))->first();
        if (!empty($customer_book)) {
            dispatch(new SendBookingInvoiceMail($request->input('email'), $customer_book));
            return [
                'success' => true
            ];
        } else {
            return [
                'success' => false,
                'message' => __('Invoice not found')
            ];
        }
    }

    public function getSeatInfo(CheckSeatInfoRequest $request): array
    {
        /** @var ListBusOrder $bus_order */
        $bus_order = ListBusOrder::where('code', $request->order_code)->first();
        if (!empty($bus_order)) {
            $booked_seats = $this->bookingService->getBookedSeatsForOrder($bus_order, $request->route_hour_id);
            $statistic_data = $this->bookingService->getStatisticData($booked_seats);
            return [
                'success' => true,
                'booked_routes' => $statistic_data['booked_routes'],
                'bus_info' => [
                    'start_date' => Carbon::parse($bus_order->date_to_start)->format('d/m/Y'),
                    'route' => $bus_order->route->name,
                    'start_time' => Carbon::createFromTimestamp($bus_order->start_time)->format('H:i'),
                    'seat_statistic' => [
                        'complete' => $statistic_data['booked_seats'],
                        'confirm' => $statistic_data['reserved_seats'],
                        'remaining' => $bus_order->bus_type->seat_quantity - ($statistic_data['booked_seats'] + $statistic_data['reserved_seats'])
                    ]
                ]
            ];
        } else {
            return [
                'success' => false,
                'seat_info' => []
            ];
        }
    }

    public function getToLocations(Request $request)
    {
        return $this->bookingService->getToLocations($request->input('from_location_id', 0));
    }

    public function ajaxLoadAssignBus(Request $request){
        $from = $request->from_location_id;
        $to = $request->to_location_id;
        $hour = $request->hour;
        $busOrders = ListBusOrder::with(['route', 'busType', 'routeHour'])
                                ->whereDate('date_to_start', Carbon::now()->format('Y-m-d'))
                                ->whereHas('route', function($q) use ($from, $to){
                                    $q->whereFrom($from)
                                    ->whereTo($to);
                                })
                                ->whereHas('routeHour', function($q) use ($hour){
                                    $q->whereHour($hour);
                                })
                                ->whereStatus('pending')
                                ->get();
        return json_encode($busOrders);
    }

    public function assignBus(Request $request){
        $fromLocations = $this->bookingService->getFromLocations();
        $user = Auth::user();
        $routeFrom = $user->location_id;

        $from = Location::whereId($routeFrom)->first();
        if($request->toLocation){
            $routeTo = $request->toLocation;
            $busOrders = ListBusOrder::with(['route', 'busType', 'routeHour'])
                                    ->whereDate('date_to_start', Carbon::now()->format('Y-m-d'))
                                    ->whereHas('route', function($q) use ($routeFrom, $routeTo){
                                        $q->whereFrom($routeFrom)
                                            ->whereTo($routeTo);
                                    })
                                    ->whereStatus('pending')
                                    ->get();
        }else{
            $busOrders = ListBusOrder::with(['route', 'busType', 'routeHour'])
                                    ->whereDate('date_to_start', Carbon::now()->format('Y-m-d'))
                                    ->whereHas('route', function($q) use ($routeFrom){
                                        $q->whereFrom($routeFrom);
                                    })
                                    ->whereStatus('pending')
                                    ->get();
        }

        $listHour = [];
        $listTo = [];
        foreach($busOrders as $bus){
            $to = $bus->route->to_location->toArray();
            $listTo[$to['id']] = $to['name'];
            $routeHour = $bus->routeHour->toArray();
            array_push($listHour, $routeHour['hour']);
        }
        $listHour = array_unique($listHour);

        $listDriver = BusDriver::whereStatus(true)
                                ->whereWorkStatus("free")
                                ->get();
        $listBuses = Bus::whereStatus(true)
                                ->whereWorkStatus("free")
                                ->get();
        return view('booking.assign', compact('user', 'from', 'fromLocations', 'listBuses', 'listDriver', 'listTo', 'listHour', 'busOrders'));
    }

    public function assignBusConfirm(Request $request){
        try {
            $user = Auth::user();
            DB::transaction(function () use ($request, $user) {
                BusAssign::create([
                    'bus_order_id'      => $request->bus_order_id,
                    'bus_id'            => $request->bus_id,
                    'bus_driver_id_01'  => $request->bus_driver_id_01,
                    'bus_driver_id_02'  => $request->bus_driver_id_02,
                    'timer'             => $request->route_time,
                    'hour_start'        => Carbon::parse(Carbon::now()->format('Y-m-d'). ' '.$request->route_hour),
                    'created_by'        => $user->id
                ]);

                // update bus order status
                ListBusOrder::whereId($request->bus_order_id)
                        ->update(['status' => 'finish']);

                // update Bus status
                Bus::whereId($request->bus_id)
                    ->update(['last_location' => $request->location_id,
                                'work_status' => 'busy'
                            ]);

                // Update Bus Driver
                BusDriver::whereId($request->bus_driver_id_01)
                        ->update(['last_location' => $request->location_id,
                            'work_status' => 'busy'
                        ]);
                if( isset($request->bus_driver_id_02) ){
                    BusDriver::whereId($request->bus_driver_id_02)
                        ->update(['last_location' => $request->location_id,
                            'work_status' => 'busy'
                        ]);
                }
            });
            return json_encode([
                'code'  => 200,
                'msg'   => "Assign Bus Successful"
            ]);
        } catch (\Exception $e) {
            // return fail
            return json_encode([
                'code'  => 201,
                'msg'   => $e->getMessage()
            ]);
        }

    }

    public function assignBusStart(Request $request){
        try {
            BusAssign::where('bus_order_id', $request->bus_order_id)
                        ->update(['status' => 'completed']);
            return json_encode([
                'code'  => 200,
                'msg'   => "Bus Start Successful"
            ]);
        } catch (\Exception $e) {
            // return fail
            return json_encode([
                'code'  => 201,
                'msg'   => $e->getMessage()
            ]);
        }
    }

    public function printBusOrder(int $bus_order)
    {
        $bus_order = ListBusOrder::with(['order_details', 'order_details.route', 'order_details.route.from_location',
            'order_details.route.to_location'])
            ->where('id', $bus_order)->first();
        return view('booking.bus_order', compact('bus_order'));
    }

    public function printBusLayout(BusType $bus_type)
    {
        return view('booking.bus_seats_layout', compact(
            'bus_type'));
    }

    public function quickLoadBookingForm(Request $request)
    {
        $request->session()->flash('agent_code', $request->input('agent_code'));
        $request->session()->flash('booking_id', $request->input('booking_id'));
        return redirect(route('booking.create'));
    }

    private function _getCurrentBookingId($bus_order_id)
    {
        $list_booking_codes = session('booking_codes');
        if (!isset($list_booking_codes[$bus_order_id])) {
            $list_booking_codes[$bus_order_id] = Str::uuid();
            session(['booking_codes' => $list_booking_codes]);
        }
        return $list_booking_codes[$bus_order_id];
    }

    private function _getBusSeatsLayout()
    {
        $bus_types = $this->bookingService->getAllBusTypes();
        $seats_layout = [];
        foreach ($bus_types as $bus_type) {
            $layout = $this->bookingService->getSeatsLayout($bus_type);
            ksort($layout);
            $seats_layout[$bus_type->id] = $layout;
        }
        return $seats_layout;
    }
}
