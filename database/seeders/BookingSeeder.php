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
        $bus = [
            '1' => [
                'A' => [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18],
                'B' => [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23]
            ],
            '2' => [
                'A' => [1,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18],
                'B' => [1,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18]
            ]
        ];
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
                    'route_hour_id' => $routeItem->id,
                    'created_by' => 1,
                    'status' => 'pending'
                ]);

                // init bus order detail
                $qty = 0;
                $seats = $bus[$busOrder->bus_type_id];
                $count = 0;
                foreach($seats as $key => $item){
                    foreach($item as $key2 => $item2){
                        $data = [
                            'bus_order_id' => $busOrder->id,
                            'route_id' => $routeItem->route->id,
                            'start_location_id' => $routeFrom,
                            'seat_id' => $item2.$key,
                            'customer_book_id' => rand(1, Customer::count()),
                            'time_to_start' => $routeStart,
                            'price' => $routeItem->price,
                            'seat_status' => 'complete',
                            'created_by' => 1
                        ];
                        $busDetail = BusOrderDetail::create($data);
                        $count++;
                    }
                }
                
                $busOrder->quantity = $count;
                $busOrder->reserved_seats = $count;
                $busOrder->booked_seats = $count;
                $busOrder->save();
            }
           
        }
    }
}
