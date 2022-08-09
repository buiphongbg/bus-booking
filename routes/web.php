<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RouteHourController;
use Illuminate\Support\Facades\Auth;
use App\Models\RouteHour;
use App\Services\BookingService;
use App\Services\RouteService;
use App\Models\ListBusOrder;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('test/route', function(){
    $routeFrom = 1;

    // $listBuses = ListBusOrder::with(['route'])
    //                             ->where('date_to_start', '>=' , Carbon::now()->format('Y-m-d'))
    //                             ->orderBy('route_id', 'desc')
    //                             ->orderBy('bus_type_id', 'asc')
    //                             ->get();

    $routeHour = RouteHour::with(['route','listBusOrder', 'busType'])
                            ->whereHour('08:00:00')
                            ->whereStatus(true)
                            ->whereHas('route', function($q) use ($routeFrom){
                                $q->whereFrom($routeFrom);
                            })
                            ->whereHas('listBusOrder', function($q){
                                $q->whereDate('date_to_start', '>=' , Carbon::now()->format('Y-m-d'));
                            })
                            ->orderBy('route_id', 'desc')
                            ->orderBy('bus_type_id', 'asc')
                            ->get();
    
    foreach($routeHour as $routeItem){
        echo $routeItem->route->getCodeAttribute() . '-' . $routeItem->busType->getCode(). '-' .strtotime("now");
        echo '<div>'.$routeItem->route->getNameAttribute() . ' (' .$routeItem->busType->name. ')</div>';
        echo '<div>Start: '.$routeItem->hour.'</div>';

        if(count($routeItem->listBusOrder) > 0){
            dd($routeItem->listBusOrder);
            echo '<div>Dang co '.count($routeItem->listBusOrder). ' tuyen chuan bi xuat phat:</div>';
            
            echo '<div style="margin-left: 50px;">';
            foreach($routeItem->listBusOrder as $key => $busOrder){
                echo '<div>#'. ($key + 1). ' - ' . $busOrder->code. ' | date Start: ' . \Carbon\Carbon::parse($busOrder->date_to_start)->format('d-m-Y'). ' | quantity: '. $busOrder->quantity.' | status: '.$busOrder->status.'</div>';
            }
            echo '</div>';
        }
        echo '<div>=============================== ~*~ ===================================</div>';
    }
});

Route::post('/location/ajax/getAllTo', [LocationController::class, 'ajaxGetAllTo'])->name('location.ajax.get_all_to');
Route::post('/route-hour/ajax/getAll', [RouteHourController::class, 'ajaxGetAll'])->name('route_hour.ajax.get_all');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/booking', [MainController::class, 'booking'])->name('booking');
});


require __DIR__.'/auth.php';
