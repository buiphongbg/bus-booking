<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Route;
use App\Models\RouteHour;

use Rap2hpoutre\FastExcel\FastExcel;
use Carbon\Carbon;

class RouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /*
        $routes = [
            [
                'from_loc_id' => 1002,
                'to_loc_id' => 1005,
                'pickup_time' => [
                    '06:00', '07:00', '08:00'
                ],
                'child_routes' => [
                    [
                        'from_loc_id' => 1002,
                        'to_loc_id' => 1003,
                        'pickup_time' => [
                            '06:00', '07:00', '08:00'
                        ],
                    ],
                    [
                        'from_loc_id' => 1002,
                        'to_loc_id' => 1004,
                        'pickup_time' => [
                            '06:00', '07:00', '08:00'
                        ],
                    ],
                    [
                        'from_loc_id' => 1003,
                        'to_loc_id' => 1004,
                        'pickup_time' => [
                            '08:00', '09:00', '10:00'
                        ],
                    ],
                    [
                        'from_loc_id' => 1003,
                        'to_loc_id' => 1005,
                        'pickup_time' => [
                            '08:00', '09:00', '10:00'
                        ]
                    ],
                    [
                        'from_loc_id' => 1004,
                        'to_loc_id' => 1005,
                        'pickup_time' => [
                            '10:00', '11:00', '12:00'
                        ]
                    ]
                ]
            ]
        ];

        $currenTime = Carbon::now()->toDateTimeString();

        $locations = Location::all();
        foreach ($routes as $route) {
            $fromLocation = $locations->where('loc_id', $route['from_loc_id'])->first();
            $toLocation = $locations->where('loc_id', $route['to_loc_id'])->first();
            $insertRoute = Route::create([
                'from' => $fromLocation->id,
                'to' => $toLocation->id,
                'parent' => 0
            ]);
            if (!empty($route['pickup_time'])) {
                $routeHours = [];
                foreach ($route['pickup_time'] as $time) {
                    $routeHours[] = [
                        'route_id' => $insertRoute->id,
                        'hour' => $time,
                        'status' => 1,
                        'created_at' => $currenTime,
                        'updated_at' => $currenTime
                    ];
                }
                RouteHour::insert($routeHours);
            }
            if (!empty($route['child_routes'])) {
                foreach ($route['child_routes'] as $childRoute) {
                    $fromLocation = $locations->where('loc_id', $childRoute['from_loc_id'])->first();
                    $toLocation = $locations->where('loc_id', $childRoute['to_loc_id'])->first();
                    $insertChildRoute = Route::create([
                        'from' => $fromLocation->id,
                        'to' => $toLocation->id,
                        'parent' => $insertRoute->id
                    ]);
                    if (!empty($childRoute['pickup_time'])) {
                        $routeHours = [];
                        foreach ($childRoute['pickup_time'] as $time) {
                            $routeHours[] = [
                                'route_id' => $insertChildRoute->id,
                                'hour' => $time,
                                'status' => 1,
                                'created_at' => $currenTime,
                                'updated_at' => $currenTime
                            ];
                        }
                        RouteHour::insert($routeHours);
                    }
                }
            }
        }*/
        $locations = Location::whereNotIn('code', ['DK', 'NT', 'TH', 'QN', 'QNG', 'DN'])
                            ->get();
        foreach($locations as $from){
            foreach($locations as $to){
                if($from->loc_id == $to->loc_id){
                    continue;
                }else{

                    //$busType = BusType::all();
                    if($to->main == 1){
                        //create tuyen table
                        if($from->main != 1){
                            // $parent = Location::where('loc_id', $from->loc_id)
                            //                     ->where('main', 1)
                            //                     ->first();
                            // $tuyen = Route::create([
                            //     'from' => $from->id,
                            //     'to' => $to->id,
                            //     'parent' => ($parent->id)  
                            // ]);                   
                        }else{
                            $tuyen = Route::create([
                                'from' => $from->id,
                                'to' => $to->id
                            ]);
                        }

                    }
                    
                    
                }
            }
        }


    }
}
