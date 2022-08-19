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

use Illuminate\Support\Facades\Storage;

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

Route::get('getmacshellexec',function()
{
    // $shellexec = shell_exec('getmac'); 
    // dd($shellexec);
    // $path = "file:\\\C:\\Users\\Public\\file.txt";
    // $path = Storage::path($path);
    // $files  = scandir($path);
    // print_r($files);

    $path = 'C:\Users\Public\file.txt'; // File or dir path
    $su = new COM("ADsSecurityUtility"); // Call interface
    $securityInfo = $su->GetSecurityDescriptor($path, 1, 1); // Call method
    $pcName = $securityInfo->owner; // Get file owner

    $pcName = explode('\\', $pcName );

    $xml= new COM("Microsoft.XMLDOM");
    $xml->async=false;
    $xmlstring = "C:\\Users\\Public\\file.xml";
    $xml->load($xmlstring);
    $tagtofind = $xml->getElementsByTagName("code");
    $items = $tagtofind->item(0)->xml;
    $items = str_replace(['<code>','</code>'], '', $items);
    unset($xml);
    unset($su);
    dd($pcName[0], $items);
});

Route::post('/location/ajax/getAllTo', [LocationController::class, 'ajaxGetAllTo'])->name('location.ajax.get_all_to');
Route::post('/route-hour/ajax/getAll', [RouteHourController::class, 'ajaxGetAll'])->name('route_hour.ajax.get_all');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/booking', [MainController::class, 'booking'])->name('booking');
});


require __DIR__.'/auth.php';
