<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Tuyen;
use App\Models\TuyenHour;

use Rap2hpoutre\FastExcel\FastExcel;
use Carbon\Carbon;

class TuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $locations = Location::all();
        $file = public_path('storage/uploads/schedules.xlsx');
        $collection = (new FastExcel)->import($file);
        // echo count($tuyenListing);
        foreach($locations as $from){
            foreach($locations as $to){
                if($from->loc_id == $to->loc_id){
                    continue;
                }else{

                    //$busType = BusType::all();
                    if($to->main == 1){
                        //create tuyen table
                        if($from->main != 1){
                            $parent = Location::where('loc_id', $from->loc_id)
                                                ->where('main', 1)
                                                ->first();
                            $tuyen = Tuyen::create([
                                'from' => $from->id,
                                'to' => $to->id,
                                'parent' => ($parent->id)  
                            ]);                   
                        }else{
                            $tuyen = Tuyen::create([
                                'from' => $from->id,
                                'to' => $to->id
                            ]);
                        }

                        // insert hour for each tuyen
                        foreach($collection as $item){
                            if($item['from'] == $from->code && $item['to'] == $to->code ){

                                for($i=1; $i<=24; $i++){
                                    $param = 'hour_'.$i;
                                    $hour = null;
                                    if($item[$param] != ""){
                                        $hour = Carbon::parse($item[$param])->format('H:i');
                                    }
                                    
                                    if(null != $hour){
                                        TuyenHour::create([
                                            'tuyen_id' => $tuyen->id,
                                            'hour' => $hour
                                        ]);
                                    }
                                }
                                
                                break;
                            }
                            
                        }

                    }
                    
                    
                }
            }
        }
        

        

    }
}
