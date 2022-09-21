<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportFilterRequest;
use App\Models\Agent;
use App\Models\Booking;
use App\Models\BusType;
use App\Models\CustomerBookDetail;
use App\Models\ListBusOrder;
use App\Models\Route;
use App\Models\RouteHour;
use App\Services\BookingService;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    protected ReportService $reportService;
    protected BookingService $bookingService;

    public function __construct(ReportService $reportService, BookingService $bookingService)
    {
        $this->reportService = $reportService;
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $page_size = 15;

        $query = CustomerBookDetail::with([
                'bus_route', 'customer', 'order_details', 'route', 'order_details.canceled_agent',
                'available_order_details', 'available_order_details.create_agent'
            ])->whereNotNull('payment_method');
        if (!empty($request->input('search_key'))) {
            $search_key = '%' . $request->input('search_key') . '%';
            $query->where('code', 'LIKE', $search_key);
            $query->orWhereHas('customer', function ($q) use ($search_key) {
                $q->where('name', 'LIKE', $search_key)
                    ->orWhere('phone', 'LIKE', $search_key);
            });
        }

        $invoices = $query->orderBy('created_at', 'DESC')->paginate($page_size);
        return view('invoice.index', compact('invoices', 'page_size'));
    }
}
