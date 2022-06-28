<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Holiday;
use App\Models\TuyenPrice;
use App\Models\Tuyen;
use App\Models\BusType;

class HolidaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $holiday = Holiday::create(
            [
                'start_date' => "2022-06-12", 
                'end_date' => "2022-06-15",
                'lock_status' => true
            ],
            [
                'start_date' => "2022-07-10", 
                'end_date' => "2022-07-15",
                'lock_status' => true
            ]
        );

        $tuyen = Tuyen::where('parent', 0)->get();
        $buses = BusType::where('status', true)->get();
        $prices = [
            "1" => "120",
            "2" => "120",
            "3" => "190",
            "4" => "120",
            "9" => "120",
            "10" => "190"
        ];
        foreach($tuyen as $item){
            foreach($buses as $itemBus){
                $reg = ($itemBus->id == 1) ? $prices[ $item->id ] : intval($prices[ $item->id ]) + 30;
                $tuyenPrice = TuyenPrice::create([
                    'tuyen_id' => $item->id,
                    'bus_type_id' => $itemBus->id,
                    'reg_price' => $reg,
                    'special_price' => $reg * 2
                ]);
            }
        }
    }
}
