<?php

namespace App\Http\Controllers;


use App\Http\Requests\BookingManagementRequest;
use App\Http\Requests\CancelConfirmedBookingRequest;
use App\Http\Requests\ConfirmPaymentBookingRequest;
use App\Models\BusOrderDetail;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingManagementController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(BookingManagementRequest $request)
    {
        $page_size = 15;
        $query = BusOrderDetail::whereIn('seat_status', ['hold', 'confirm', 'complete']);
        $query->whereHas('bus_order', function ($query) use ($request) {
            if (!empty($request->route_id)) {
                $query->where('route_id', $request->route_id);
            }
            if (!empty($request->start_date)) {
                $query->where('date_to_start', $request->start_date);
            } else {
                $query->where('date_to_start', '>=', Carbon::now()->toDateString());
            }
        });
        if (!empty($request->customer_phone) || !empty($request->customer_name)) {
            $query->whereHas('customer_book.customer', function ($query) use ($request) {
                if (!empty($request->customer_phone)) {
                    $query->where('phone', 'like', '%' . $request->customer_phone . '%');
                }
                if (!empty($request->customer_name)) {
                    $query->where('name', 'like', '%' . $request->customer_name . '%');
                }
            });
        }

        $order_details = $query->with(['bus_order', 'route', 'customer_book.customer'])
            ->paginate($page_size);
        return view('booking_management.index', compact('order_details', 'page_size'));
    }

    public function getOrderDetailInfo(BusOrderDetail $order_detail)
    {
        $route_name = $order_detail->route->name;
        $order_detail = $order_detail->only(['id', 'seat_id', 'price']);
        $order_detail['route_name'] = $route_name;
        return [
            'success' => true,
            'order_detail' => $order_detail
        ];
    }

    public function cancelBooking(CancelConfirmedBookingRequest $request, BusOrderDetail $order_detail): array
    {
        $result = $this->bookingService->cancelBooking($order_detail->id, $request);
        if ($result['success']) {
            return [
                'success' => true
            ];
        }
        return [
            'success' => true,
            'message' => $result['message']
        ];
    }

    public function confirmPayment(ConfirmPaymentBookingRequest $request, BusOrderDetail $order_detail)
    {

    }
}
