<?php


namespace App\Services;


use App\Dtos\BusOrderItemData;
use App\Events\BookingCancelled;
use App\Events\BookingUpdated;
use App\Events\BusStarted;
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
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class BusAssignService
{
    protected RouteService $routeService;
    protected SettingService $settingService;

    public function __construct(RouteService $routeService, SettingService $settingService, CustomerService $customerService)
    {
        $this->routeService = $routeService;
        $this->settingService = $settingService;
    }

    public function listDrivers(int $locationId = 0)
    {
        if (empty($locationId)) {
            return BusDriver::whereStatus(true)
                //->whereWorkStatus('free')
                ->get();
        } else {
            return BusDriver::whereStatus(true)
                //->whereWorkStatus('free')
                ->where(function ($query) use ($locationId) {
                    $query->where('current_location', $locationId)
                        ->orWhere('current_location', 0);
                })
                ->get();
        }
    }

    public function listBuses(int $locationId = 0)
    {
        if (empty($locationId)) {
            return Bus::whereStatus(true)
                ->get();
        } else {
            return Bus::whereStatus(true)
                ->where(function ($query) use ($locationId) {
                    $query->where('current_location', $locationId)
                        ->orWhere('current_location', 0);
                })
                ->get();
        }
    }

    public function assignBus(BusAssignRequest $request)
    {
        DB::beginTransaction();
        try {
            /** @var BusDriver $driver */
            $driver = BusDriver::lockForUpdate()->find($request->bus_driver_1);
            if (empty($driver)) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin lái xe chưa chính xác'), 400);
            }
            if ($driver->work_status != BusDriver::STATUS_FREE) {
                DB::rollBack();
                throw  new DataInvalidException(__('Lái xe đã được chỉ định'), 400);
            }
            if ($driver->license_exp < Carbon::now()->toDateString()) {
                throw  new DataInvalidException(__('Giấy phép lái xe của tài xế đã hết hạn'), 400);
            }

            if (!empty($request->bus_driver_2)) {
                $driver2 = BusDriver::lockForUpdate()->find($request->bus_driver_2);
                if (empty($driver2)) {
                    DB::rollBack();
                    throw  new DataInvalidException(__('Thông tin lái xe chưa chính xác'), 400);
                }
                if ($driver2->work_status != BusDriver::STATUS_FREE) {
                    DB::rollBack();
                    throw  new DataInvalidException(__('Lái xe đã được chỉ định'), 400);
                }
            }

            /** @var Bus $bus */
            $bus = Bus::lockForUpdate()->find($request->bus_id);
            if (empty($bus)) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin xe chưa chính xác'), 400);
            }
            if ($bus->work_status != Bus::STATUS_FREE) {
                DB::rollBack();
                throw  new DataInvalidException(__('Xe đã được chỉ định, vui lòng chọn xe khác'), 400);
            }
            if (empty($bus->exp) || $bus->exp < Carbon::now()->toDateString()) {
                throw  new DataInvalidException(__('Xe đã hết hạn đăng kiểm, vui lòng kiểm tra lại'), 400);
            }
            /** @var ListBusOrder $busOrder */
            $busOrder = ListBusOrder::lockForUpdate()->find($request->bus_order_id);

            $busAssign = BusAssign::create([
                'bus_order_id'      => $request->bus_order_id,
                'bus_id'            => $request->bus_id,
                'bus_driver_id_01'  => $request->bus_driver_1,
                'bus_driver_id_02'  => $request->bus_driver_2 ?? 0,
                'timer'             => $busOrder->route->timer,
                'hour_start'        => date('Y-m-d H:i:s', $busOrder->start_time),
                'created_by'        => Auth::id()
            ]);

            $driver->update([
                'work_status' => BusDriver::STATUS_ASSIGNED
            ]);
            if (!empty($driver2)) {
                $driver2->update([
                    'work_status' => BusDriver::STATUS_ASSIGNED
                ]);
            }
            $bus->update([
                'work_status' => Bus::STATUS_ASSIGNED
            ]);
            $busOrder->update([
                'status' => ListBusOrder::STATUS_FINISH
            ]);

            DB::commit();
            $busAssign->load(['busDriver01', 'busDriver02', 'bus']);
            return $busAssign;
        } catch (DataInvalidException $exception) {
            DB::rollBack();
            throw new BadRequestException($exception->getMessage());
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[AssignBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new BadRequestException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }

    public function unassignedBus(int $busAssignId): bool
    {
        DB::beginTransaction();
        try {
            /** @var BusAssign $busAssign */
            $busAssign = BusAssign::lockForUpdate()->find($busAssignId);
            if (empty($busAssign)) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin chuyến xe chưa chính xác'), 400);
            }
            if ($busAssign->status == BusAssign::STATUS_PENDING) {
                $busAssign->bus->update(['work_status' => Bus::STATUS_FREE]);
                $busAssign->busDriver01->update(['work_status' => Bus::STATUS_FREE]);
                if (!empty($busAssign->busDriver02)) {
                    $busAssign->busDriver02->update(['work_status' => Bus::STATUS_FREE]);
                }
                $busAssign->delete();
                DB::commit();
                return true;
            } else {
                DB::rollBack();
                throw  new DataInvalidException(__('Chuyến xe đã khởi hành'), 400);
            }
        } catch (DataInvalidException $exception) {
            DB::rollBack();
            throw new BadRequestException($exception->getMessage());
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[UnassignedBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new BadRequestException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }

    public function startBus(int $busAssignId): BusAssign
    {
        DB::beginTransaction();
        try {
            /** @var BusAssign $busAssign */
            $busAssign = BusAssign::lockForUpdate()->find($busAssignId);
            if (empty($busAssign)) {
                DB::rollBack();
                throw  new DataInvalidException(__('Thông tin chuyến xe chưa chính xác'), 400);
            }

            $busAssign->update([
                'status' => BusAssign::STATUS_STARTED,
                'hour_start' => Carbon::now()->toDateTimeString()
            ]);
            $busAssign->bus->update([
                'work_status' => Bus::STATUS_BUSY,
                'last_location' => $busAssign->busOrder->route->from,
                'current_location' => $busAssign->busOrder->route->to
            ]);
            $busAssign->busDriver01->update([
                'work_status' => Bus::STATUS_BUSY,
                'last_location' => $busAssign->busOrder->route->from,
                'current_location' => $busAssign->busOrder->route->to
            ]);
            if (!empty($busAssign->busDriver02)) {
                $busAssign->busDriver02->update([
                    'work_status' => Bus::STATUS_BUSY,
                    'last_location' => $busAssign->busOrder->route->from,
                    'current_location' => $busAssign->busOrder->route->to
                ]);
            }
            DB::commit();
            event(new BusStarted($busAssign));
            return $busAssign;
        } catch (DataInvalidException $exception) {
            DB::rollBack();
            throw new BadRequestException($exception->getMessage());
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[StartBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new BadRequestException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }

    public function handleBusFinished(int $busAssignId): bool
    {
        DB::beginTransaction();
        try {
            /** @var BusAssign $busAssign */
            $busAssign = BusAssign::lockForUpdate()->find($busAssignId);
            if (empty($busAssign)) {
                throw  new DataInvalidException(__('Thông tin chuyến xe chưa chính xác'), 400);
            }
            $busAssign->update(['status' => BusAssign::STATUS_COMPLETED]);
            $busAssign->bus->update(['work_status' => Bus::STATUS_FREE]);
            $busAssign->busDriver01->update(['work_status' => Bus::STATUS_FREE]);
            if (!empty($busAssign->busDriver02)) {
                $busAssign->busDriver02->update(['work_status' => Bus::STATUS_FREE]);
            }
            DB::commit();
            return true;
        } catch (DataInvalidException $exception) {
            DB::rollBack();
            throw new BadRequestException($exception->getMessage());
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[StartBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new BadRequestException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }

    public function resetStartedBus(int $busAssignId): bool
    {
        DB::beginTransaction();
        try {
            /** @var BusAssign $busAssign */
            $busAssign = BusAssign::lockForUpdate()->find($busAssignId);
            if (empty($busAssign)) {
                throw  new DataInvalidException(__('Thông tin chuyến xe chưa chính xác'), 400);
            }
            if ($busAssign->status !== BusAssign::STATUS_STARTED) {
                throw  new DataInvalidException(__('Chuyến xe chưa khởi hành'), 400);
            }
            $busAssign->delete();
            DB::commit();
            return true;
        } catch (DataInvalidException $exception) {
            DB::rollBack();
            throw new BadRequestException($exception->getMessage());
        } catch (\Exception $exception) {
            DB::rollBack();
            Log::error('[StartBus] Error: ' . $exception->getMessage() . '. ' . $exception->getFile() . ':' . $exception->getLine());
            throw new BadRequestException(__('Đã có lỗi xảy ra khi, vui lòng thử lại sau.'));
        }
    }
}
