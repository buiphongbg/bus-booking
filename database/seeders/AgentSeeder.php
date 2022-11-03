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
        Agent::create([
            'name' => "NV 01",
            "code" => "NV01",
            "phone" => "090923242452"
        ]);

        Agent::create([
            'name' => "NV 02",
            "code" => "NV02",
            "phone" => "090923242452"
        ]);
    }
}
