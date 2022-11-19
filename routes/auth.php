<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BusTypeController;
use App\Http\Controllers\BusDriverController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\RouteHourController;
use App\Http\Controllers\BookingManagementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BusOrderController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BusAssignmentController;

Route::middleware('auth')->group(function () {
    /*
        Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])
                    ->name('verification.notice');

        Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
                    ->middleware(['signed', 'throttle:6,1'])
                    ->name('verification.verify');

        Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                    ->middleware('throttle:6,1')
                    ->name('verification.send');

        Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
                    ->name('password.confirm');

        Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    */
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
            ->name('logout');

    Route::resource('users', UserController::class);

    Route::middleware('role_or_permission:Administrators|locations')->group(function () {
        Route::resource('locations', LocationController::class);
    });

    Route::get('/customers/auto-complete', [CustomerController::class, 'getDataForAutoComplete'])->name('customers.auto_complete');

    Route::resource('customers', CustomerController::class);

    Route::middleware('role_or_permission:Administrators|bus-types')->group(function () {
        Route::get('bus-types/draw/{id}', [BusTypeController::class, 'draw'])->name('bus-types.draw');
        Route::post('bus-types/draw/{id}', [BusTypeController::class, 'updateLayout'])->name('bus-types.update_layout');
        Route::resource('bus-types', BusTypeController::class);
    });

    Route::resource('holidays', HolidayController::class);

    Route::get('routes/check-relation/{route}', [RouteController::class, 'checkRelateData'])->name('routes.check_relation');

    Route::middleware('role_or_permission:Administrators|routes')->group(function () {
        Route::resource('routes', RouteController::class);
    });

    Route::get('bus-driver/get-list-driver2', [BusDriverController::class, 'getDriver02'])->name('bus_driver.get_list_driver2');
    Route::resource('bus-driver', BusDriverController::class);

    Route::get('test/bus-driver', function(){
        $listDirver = App\Models\BusDriver::whereWorkStatus('free')
                                ->whereStatus(1)
                                ->where('id', '<>', 1)
                                ->pluck('name','id');
        dd(json_encode($listDirver) );
    });

    Route::resource('bus', BusController::class);

    Route::group(['prefix' => 'route-hours', 'middleware' => 'role_or_permission:Administrators|route_hours'], function () {
        Route::get('/', [RouteHourController::class, 'index'])->name('route_hours.index');
        Route::post('/', [RouteHourController::class, 'store'])->name('route_hours.store');
        Route::get('/get-list', [RouteHourController::class, 'listRouteHours'])->name('route_hours.list_route_hours');
        Route::put('/{route_hour}', [RouteHourController::class, 'update'])->name('route_hours.update');
        Route::delete('/{route_hour}', [RouteHourController::class, 'destroy'])->name('route_hours.destroy');
    });

    Route::group(['prefix' => 'booking'], function () {
        Route::middleware('role_or_permission:Administrators|booking.create')->group(function () {
            Route::get('/create', [BookingController::class, 'create'])->name('booking.create');
            Route::post('/create', [BookingController::class, 'createStep1Post'])->name('booking.submit_step1');
            Route::post('/book-seat', [BookingController::class, 'bookSeat'])->name('booking.book_seat');
            Route::post('/confirm', [BookingController::class, 'confirm'])->name('booking.confirm');
        });
        Route::middleware('role_or_permission:Administrators|booking.index')->group(function () {
            Route::get('/', [BookingController::class, 'viewBusForm'])->name('booking');
        });

        Route::middleware('role_or_permission:Administrators|booking.assign')->group(function () {
            Route::get('/assign', [BusAssignmentController::class, 'assignBus'])->name('booking.bus_assign');
            Route::post('/assign/confirm', [BusAssignmentController::class, 'assignBusConfirm'])->name('booking.bus_assign.confirm');
            Route::post('/assign/cancel', [BusAssignmentController::class, 'assignBusCancel'])->name('booking.bus_assign.cancel');
            Route::post('/assign/start', [BusAssignmentController::class, 'assignBusStart'])->name('booking.bus_assign.start');
            Route::post('/assign/reset', [BusAssignmentController::class, 'resetStartedBus'])->name('booking.bus_assign.reset');
        });

        Route::get('/check-price', [BookingController::class, 'checkPrice'])->name('booking.check_price');
        Route::post('/change-agent', [BookingController::class, 'changeAgent'])->name('booking.change_agent');
        Route::get('/summary', [BookingController::class, 'summary'])->name('booking.summary');
        Route::get('/seat-layout', [BookingController::class, 'loadSeatLayout'])->name('booking.seat_layout');
        Route::get('/seat-info', [BookingController::class, 'getSeatInfo'])->name('booking.seat_info');
        Route::get('/to-locations', [BookingController::class, 'getToLocations'])->name('booking.to_locations');
        Route::delete('/{id}', [BookingController::class, 'cancelBooking'])->name('booking.cancel');

        Route::get('/print-bus-layout/{bus_type}', [BookingController::class, 'printBusLayout'])->name('booking.print_bus_layout');
        Route::get('/print-bus-order/{bus_order}', [BookingController::class, 'printBusOrder'])->name('booking.print_bus_order');
        Route::post('/send-e-ticket', [BookingController::class, 'sendETicket'])->name('booking.send_e_ticket');
        Route::post('/seat-note', [BookingController::class, 'updateSeatNote'])->name('booking.update_seat_note');
        Route::post('/quick-load-form', [BookingController::class, 'quickLoadBookingForm'])->name('booking.quick_load_form');
    });

    Route::group([
        'prefix' => 'booking-management',
        'middleware' => 'role_or_permission:Administrators|booking_management.index'
    ], function () {
        Route::get('/', [BookingManagementController::class, 'index'])->name('booking_management.index');
        Route::get('/routes', [BookingManagementController::class, 'getRoutes'])->name('booking_management.routes');
        Route::put('/bus-orders/confirm-payment', [BookingManagementController::class, 'confirmPayment'])->name('booking_management.bus_orders.confirm_payment');
        Route::get('/bus-orders/{id?}', [BookingManagementController::class, 'getOrderDetailInfo'])->name('booking_management.bus_orders.detail');
        Route::delete('/bus-orders/{order_detail}', [BookingManagementController::class, 'cancelBooking'])->name('booking_management.bus_orders.cancel');
        Route::get('/buses-for-change', [BookingManagementController::class, 'getDataForChangeDate'])->name('booking_management.list_bus_for_change');
        Route::get('/available-seats', [BookingManagementController::class, 'getAvailableSeats'])->name('booking_management.list_available_seats');
        Route::post('/change-date', [BookingManagementController::class, 'changeDate'])->name('booking_management.change_date');
        Route::post('/verify-agent-code', [BookingManagementController::class, 'verifyAgentCode'])->name('booking_management.verify_agent_code');
    });

    Route::group(['prefix' => 'bus-orders', 'middleware' => 'role_or_permission:Administrators|bus_orders.index'], function () {
        Route::get('/lock-management', [BusOrderController::class, 'lockManagement'])->name('bus_orders.index');
        Route::get('/lock-management/list-bus', [BusOrderController::class, 'getListBusForLock'])->name('bus_orders.list_bus_for_lock');
        Route::post('/lock-management/lock-bus', [BusOrderController::class, 'lockBusOrder'])->name('bus_orders.lock_bus');

    });

    Route::group(['prefix' => 'reports'], function () {
        Route::group(['middleware' => 'role_or_permission:Administrators|reports.index'], function () {
            Route::get('/', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/list-bus-orders', [ReportController::class, 'getListBusOrder'])->name('reports.list_bus_orders');
        });
        Route::group(['middleware' => 'role_or_permission:Administrators|reports.agent'], function () {
            Route::get('/by-agents', [ReportController::class, 'reportByAgent'])->name('reports.by_agents');
        });
    });

    Route::group(['prefix' => 'invoices', 'middleware' => 'role_or_permission:Administrators|invoices.index'], function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('invoices.index');
    });

    Route::group(['prefix' => 'settings'], function () {
        Route::group(['middleware' => 'role_or_permission:Administrators|settings.index'], function () {
            Route::get('/', [SettingController::class, 'index'])->name('settings.index');
            Route::post('/', [SettingController::class, 'update'])->name('settings.update');
            Route::get('/email-template', [SettingController::class, 'emailTemplateSetting'])->name('settings.email_template');
            Route::post('/email-template', [SettingController::class, 'saveEmailTemplateSetting'])->name('settings.update_email_template');
            Route::get('/invoice-template', [SettingController::class, 'invoiceTemplateSetting'])->name('settings.invoice_template');
            Route::post('/invoice-template', [SettingController::class, 'saveInvoiceTemplateSetting'])->name('settings.update_invoice_template');
        });
        Route::group(['middleware' => 'role_or_permission:Administrators|settings.restrictions'], function () {
            Route::get('/restrictions', [SettingController::class, 'restrictions'])->name('settings.restrictions');
            Route::post('/restrictions', [SettingController::class, 'updateRestriction'])->name('settings.update_restriction');
            Route::post('/restrictions/item', [SettingController::class, 'addRestrictionItem'])->name('settings.update_restriction_item');
            Route::delete('/restrictions/item', [SettingController::class, 'removeRestrictionItem'])->name('settings.remove_restriction_item');
            Route::get('/access-limit', [SettingController::class, 'accessLimit'])->name('settings.access_limit');
            Route::post('/access-limit', [SettingController::class, 'addLimitItem'])->name('settings.access_limit.add_item');
            Route::delete('/access-limit', [SettingController::class, 'removeLimitItem'])->name('settings.access_limit.delete_item');
        });
    });

    Route::group(['middleware' => 'role_or_permission:Administrators|roles.permissions'], function () {
        Route::get('roles/permissions', [RoleController::class, 'rolePermissions'])->name('roles.permissions');
        Route::post('roles/permissions', [RoleController::class, 'updateRolePermissions'])->name('roles.update_permissions');
    });

    Route::resource('roles', RoleController::class);

    Route::get('/agents/get-code', [AgentController::class, 'getCode'])->name('agents.get_code');

    Route::resource('agents', AgentController::class);
});
