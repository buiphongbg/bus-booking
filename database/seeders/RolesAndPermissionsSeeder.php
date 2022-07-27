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
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        Permission::create(['name' => 'users.*']);
        Permission::create(['name' => 'bus_drivers.*']);
        Permission::create(['name' => 'customers.*']);
        Permission::create(['name' => 'locations.*']);
        Permission::create(['name' => 'bus_types.*']);
        Permission::create(['name' => 'booking.*']);

        // or may be done by chaining
        $role = Role::create(['name' => 'manager'])
            ->givePermissionTo(['users.*', 'bus_drivers.*', 'locations.*', 'bus_types.*']);
        $manager = User::create([
            'name' => 'Manager 01',
            'email' => 'manager_01@gmail.com',
            'password' => bcrypt('123456'),
        ]);
        $manager->assignRole($role);

        $role = Role::create(['name' => 'admin']);
        $role->givePermissionTo(Permission::all());
        $admin = User::create([
            'name' => 'Issac',
            'email' => 'issac@gmail.com',
            'password' => bcrypt('123456'),
        ]);
        $admin->assignRole($role);

        $role = Role::create(['name' => 'agent']);
        /*
        $role->givePermissionTo('booking');
        $locations = Location::get();
        foreach($locations as $item){
            $agent = User::create([
                'name' => 'Agent '. $item->location,
                'email' => 'agent_'. $item->id .'@gmail.com',
                'password' => bcrypt('123456'),
                'location_id' => $item->id
            ]);
            $agent->assignRole($role);
        }
        */

    }
}
