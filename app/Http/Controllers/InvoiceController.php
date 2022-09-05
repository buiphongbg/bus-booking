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
        $invoices = CustomerBookDetail::with(['bus_order', 'customer'])->paginate($page_size);
        return view('invoice.index', compact('invoices', 'page_size'));
    }
}
