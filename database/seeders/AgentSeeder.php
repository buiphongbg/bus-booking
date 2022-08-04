<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Agent;
use App\Models\User;
use App\Models\Location;
use Spatie\Permission\Models\Role;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Agent::create([
        //     'name' => "NV 01",
        //     "code" => "NV01",
        //     "phone" => "090923242452"
        // ]);
        $role = Role::where(['name' => 'agent'])->get();
        $locations = Location::get();
        foreach($locations as $item){
            $agent = User::create([
                'name' => 'Agent '. $item->location,
                'email' => 'test'. $item->id .'@gmail.com',
                'password' => bcrypt('123456'),
                'location_id' => $item->id
            ]);
            $agent->assignRole($role);
        }

        Agent::create([
            'name' => "NV 03",
            "code" => "NV01",
            "phone" => "090923242452"
        ]);

        Agent::create([
            'name' => "NV 04",
            "code" => "NV01",
            "phone" => "090923242452"
        ]);
    }
}
