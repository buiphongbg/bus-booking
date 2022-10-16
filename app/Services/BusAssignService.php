<?php


namespace App\Services;


use App\Dtos\BusOrderItemData;
use App\Events\BookingCancelled;
use App\Events\BookingUpdated;
use App\Exceptions\DataInvalidException;
use App\Http\Requests\BookingChangeDateRequest;
use App\Http\Requests\BookSeatRequest;
use App\Http\Requests\BusAssignRequest;
use App\Http\Requests\CancelConfirmedBookingRequest;
use App\Http\Requests\ConfirmBookingRequest;
use App\Http\Requests\ConfirmPaymentBookingRequest;
use App\Http\Requests\GetBookingOrderRequest;
use App\Models\Agent;
use App\Models\AgentActionLog;
use App\Models\Bus;
use App\Models\BusAssign;
use App\Models\BusDriver;
use App\Models\BusType;
use App\Models\Customer;
use App\Models\CustomerBookDetail;
use App\Models\CustomerLog;
use App\Models\Holiday;
use App\Models\ListBusOrder;
use App\Models\Location;
use App\Models\LockBusOrder;
use App\Models\Route;
use App\Models\RouteHour;
use App\Models\BusOrderDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use JetBrains\PhpStorm\ArrayShape;

class BusAssignService
{
    protected RouteService $routeService;
    protected SettingService $settingService;

    public function __construct(RouteService $routeService, SettingService $settingService, CustomerService $customerService)
    {
        $this->routeService = $routeService;
        $this->settingService = $settingService;
    }

    public function listDrivers()
    {
        return BusDriver::whereStatus(true)
            ->get();
    }

    public function listBuses()
    {
        return Bus::whereStatus(true)
            ->get();
    }

    public function assignBus(BusAssignRequest $request): bool
    {
        DB::beginTransaction();
        try {
            /** @var BusDriver $driver */
            $driver = BusDriver::lockForUpdate()->find($request->bus_driver_1);
            if (empty($driver) && $driver->status != BusDriver::STATUS_FREE) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin lái xe chưa chính xác'), 400);
            }
            /** @var Bus $bus */
            $bus = Bus::lockForUpdate()->find($request->bus_id);
            if (empty($bus) && $bus->status != Bus::STATUS_FREE) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin xe chưa chính xác'), 400);
            }
            /** @var ListBusOrder $busOrder */
            $busOrder = ListBusOrder::lockForUpdate()->find($request->bus_order_id);

            BusAssign::create([
                'bus_order_id'      => $request->bus_order_id,
                'bus_id'            => $request->bus_id,
                'bus_driver_id_01'  => $request->bus_driver_1,
                'bus_driver_id_02'  => $request->bus_driver_id_2 ?? 0,
                'timer'             => $busOrder->route->timer,
                'hour_start'        => date('Y-m-d H:i:s', $busOrder->start_time),
                'created_by'        => Auth::id()
            ]);

            $driver->update([
                'work_status' => BusDriver::STATUS_ASSIGNED
            ]);
            $bus->update([
                'work_status' => Bus::STATUS_ASSIGNED
            ]);
            $busOrder->update([
                'status' => ListBusOrder::STATUS_FINISH
            ]);

            DB::commit();
            return true;
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[AssignBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new DataInvalidException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }

    public function startBus(int $busAssignId): bool
    {
        DB::beginTransaction();
        try {
            /** @var BusAssign $busAssign */
            $busAssign = BusAssign::lockForUpdate()->find($busAssignId);
            if (empty($busAssign)) {
                throw  new DataInvalidException(__('Thông tin chuyến xe chưa chính xác'), 400);
            }
            $busAssign->update(['status' => BusAssign::STATUS_STARTED]);
            $busAssign->bus->update(['work_status' => Bus::STATUS_BUSY]);
            $busAssign->busDriver01->update(['work_status' => Bus::STATUS_BUSY]);
            if (!empty($busAssign->busDriver02)) {
                $busAssign->busDriver02->update(['work_status' => Bus::STATUS_BUSY]);
            }
            DB::commit();
            return true;
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[StartBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new DataInvalidException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }
}
