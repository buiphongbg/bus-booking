<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\MainController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\TuyenHourController;

use App\Models\Location;
use App\Models\Tuyen;
use App\Models\TuyenPrice;
use App\Models\BusType;
use App\Models\ListXeOrder;
use Rap2hpoutre\FastExcel\FastExcel;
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
    return view('welcome');
});

Route::get('test/locations', function(){
    // $tuyen_id = 1;
    // $tuyen = Tuyen::find($tuyen_id)->first();
    // dd($tuyen->from, $tuyen->to, $tuyen->getLocation($tuyen->from), $tuyen->getLocation($tuyen->to));
    /*
    //$date = Carbon::now()->addDays(7)->format('d-m-Y');
    $priceList = TuyenPrice::all();
    for($i=1; $i<7; $i++){
        foreach($priceList as $item){
            ListXeOrder::create([
                'code' => Carbon::now()->addDays($i)->format('dmY').$i, 
                'tuyen_xe_id' =>$item->id, 
                'ngay_khoi_hanh' => Carbon::now()->addDays($i), 
                'pos_midpoint' => abs($item->from - $item->to), 
                'created_by' => 1
            ]);
        }
    }*/
});

Route::post('/location/ajax/getAllTo', [LocationController::class, 'ajaxGetAllTo'])->name('location.ajax.get_all_to');
Route::post('/tuyen-hour/ajax/getAll', [TuyenHourController::class, 'ajaxGetAll'])->name('tuyen_hour.ajax.get_all');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/booking', [MainController::class, 'booking'])->name('booking');
});


require __DIR__.'/auth.php';
