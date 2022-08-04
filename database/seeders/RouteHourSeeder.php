<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;
use App\Models\RouteHour;

class RouteHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //create route hour
        $from = 1; 
        $to = 2;
        $route = Route::where(['from'=>$from, 'to'=>$to])->first();

        $data = [
            ['hour' => '08:00:00', 'bus_type' => 1, 'qty' => 2],
            ['hour' => '08:00:00', 'bus_type' => 2, 'qty' => 1],
            ['hour' => '09:00:00', 'bus_type' => 1, 'qty' => 1],
            ['hour' => '10:00:00', 'bus_type' => 1, 'qty' => 2],
            ['hour' => '11:00:00', 'bus_type' => 1, 'qty' => 1],
        ];
        foreach($data as $item){
            //$price = ($item['bus_type'] == 1) ? 100000 : 200000;
            RouteHour::create([
                'route_id'      => $route->id, 
                'hour'          => $item['hour'], 
                'bus_type_id'   => $item['bus_type'], 
                'quantity'      => $item['qty'], 
                'price'         => ($item['bus_type'] == 1) ? 100000 : 200000, 
                'is_holiday'    => false
            ]);
        }

        $from = 2; 
        $to = 1;
        $route = Route::where(['from'=>$from, 'to'=>$to])->first();

        $data = [
            ['hour' => '01:00:00', 'bus_type' => 2, 'qty' => 1],
            ['hour' => '03:00:00', 'bus_type' => 1, 'qty' => 1],
            ['hour' => '03:30:00', 'bus_type' => 1, 'qty' => 1],
            ['hour' => '04:15:00', 'bus_type' => 1, 'qty' => 1],
            ['hour' => '06:00:00', 'bus_type' => 2, 'qty' => 1],
            ['hour' => '07:00:00', 'bus_type' => 2, 'qty' => 1]
        ];
        foreach($data as $item){
            //$price = ($item['bus_type'] == 1) ? 100000 : 200000;
            RouteHour::create([
                'route_id'      => $route->id, 
                'hour'          => $item['hour'], 
                'bus_type_id'   => $item['bus_type'], 
                'quantity'      => $item['qty'], 
                'price'         => ($item['bus_type'] == 1) ? 100000 : 200000, 
                'is_holiday'    => false
            ]);
        }
    }
}
