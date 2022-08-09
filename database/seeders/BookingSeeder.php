<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\Customer;
use App\Models\RouteHour;
use App\Models\ListBusOrder;
use App\Models\BusOrderDetail;
use Illuminate\Support\Facades\Auth;

use App\Services\BookingService;
use App\Services\RouteService;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $routeFrom = 1;
        $routeStart = '08:00:00';
        $routeHour = RouteHour::with(['route','listBusOrder', 'busType'])
                                ->whereHas('route', function($q) use ($routeFrom){
                                    $q->whereFrom($routeFrom);
                                })
                               
                                ->whereHour($routeStart)
                                ->whereStatus(true)
                                ->orderByDesc('route_id', 'bus_type_id')
                                ->get();
        foreach($routeHour as $routeItem){
            $busQty = $routeItem->quantity;
            
            for($i=1; $i<=$busQty; $i++){
                $busOrder = ListBusOrder::create([
                    'code' => $routeItem->route->getCodeAttribute() . '-' . $routeItem->busType->getCode().'-'. $i.'-'.strtotime('now'),
                    'route_id' => $routeItem->route->id,
                    'bus_type_id' => $routeItem->busType->id,
                    'pos_midpoint' => $routeItem->route->getMidpointCountAttribute(),
                    'date_to_start' => Carbon::now()->format('Y-m-d'),
                    'created_by' => 1,
                    'status' => 'pending'
                ]);

                $routeSer = new RouteService();
                $bookingSer = new BookingService($routeSer);
                $seats = $bookingSer->getSeatsLayout($routeItem->busType);
                
                $qty = 0;
                foreach($seats as $key => $item){
                    for($j=1; $j<=$item['total']; $j++){
                        $data = [
                            'bus_order_id' => $busOrder->id,
                            'route_id' => $routeItem->route->id,
                            'start_location_id' => $routeFrom,
                            'seat_id' => $key.$j,
                            'customer_book_id' => rand(1, Customer::count()),
                            'time_to_start' => $routeStart,
                            'price' => $routeItem->price,
                            'seat_status' => 'complete',
                            'created_by' => 1
                        ];
                        $busDetail = BusOrderDetail::create($data);
                        if(isset($busDetail)){
                            $qty++;
                            unset($busDetail);
                        }
                    }
                }

                if($qty == $busQty){
                    $busOrder->status = "finish";
                }else{
                    $busOrder->status = "pending";
                }
                $busOrder->quantity = $qty;
                $busOrder->reserved_seats = $qty;
                $busOrder->booked_seats = $qty;
                $busOrder->save();
            }
           
        }
    }
}
