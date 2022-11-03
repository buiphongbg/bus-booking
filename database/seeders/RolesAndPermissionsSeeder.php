<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Location;
use App\Models\BusType;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // done by chaining
        $adminRole = Role::create([
            'name' => 'Administrators',
            'guard_name' => 'web'
        ]);
        $mangerRole = Role::create([
            'name' => 'Managers',
            'guard_name' => 'web'
        ]);

        $manager = User::create([
            'name' => 'Manager 01',
            'email' => 'manager_01@gmail.com',
            'password' => bcrypt('123456'),
        ]);
        $manager->assignRole($mangerRole);

        $admin = User::create([
            'name' => 'Issac',
            'email' => 'issac@gmail.com',
            'password' => bcrypt('123456'),
        ]);
        $admin->assignRole($adminRole);
    }
}
