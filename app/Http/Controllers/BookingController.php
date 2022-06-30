<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetBookingOrderRequest;
use App\Models\Booking;
use App\Models\BusType;
use App\Models\Location;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Services\BookingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();
        $busTypes = BusType::all();
        $locations = Location::all();
        return view('booking.create', compact('user', 'busTypes', 'locations'));
    }

    public function createStep1Post(GetBookingOrderRequest $request)
    {
        $bus_type = BusType::where('id', $request->bus_type_id)->first();
        if (!empty($bus_type)) {
            $xe_orders = $this->bookingService->getOrder($request);
            $seats_layout = $this->bookingService->getSeatsLayout($bus_type);

            $listBusLayout = [];

            foreach ($xe_orders as $xe_order) {
                $view = View::make('booking.bus_seats_form_' . $bus_type->seat_quantity, compact(
                    'seats_layout', 'xe_order'));
                $listBusLayout[] = $view->render();
            }

            return [
                'html' => implode(PHP_EOL, $listBusLayout)
            ];
        }
        return [
            'success' => false,
            'message' => __('invalid_data')
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBookingRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBookingRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBookingRequest  $request
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function destroy(Booking $booking)
    {
        //
    }
}
