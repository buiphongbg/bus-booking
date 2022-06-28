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
        Permission::create(['name' => 'can users']);
        Permission::create(['name' => 'can bus_drivers']);
        Permission::create(['name' => 'can customers']);
        Permission::create(['name' => 'can locations']);
        Permission::create(['name' => 'can bustypes']);
        Permission::create(['name' => 'can booking']);

        // or may be done by chaining
        $role = Role::create(['name' => 'manager'])
            ->givePermissionTo(['can users', 'can bus_drivers', 'can locations', 'can bustypes']);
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

        BusType::create([
            'name' => 'Xe Khach',
            'seat_quantity' => 44
        ]);

        BusType::create([
            'name' => 'Xe VIP',
            'seat_quantity' => 33
        ]);

        Location::create([
            'code' => 'New Mexico',
            'name' => 'NM',
            'loc_id' => 1,
            'address' => '123 abc',
            'city' => 'New Mexico',
            'phone' => '4803297930'
        ]);

        Location::create([
            'code' => 'DL',
            'name' => 'Dallas',
            'loc_id' => 2,
            'address' => '',
            'city' => 'Dallas',
            'phone' => '4803297930'
        ]);

        Location::create([
            'code' => 'HT',
            'name' => 'Houston',
            'loc_id' => 2,
            'main' => false,
            'address' => '2345 sdsdfsdf',
            'city' => 'Houston',
            'phone' => '4803297930'
        ]);

        Location::create([
            'code' => 'CA',
            'name' => 'California',
            'loc_id' => 3,
            'address' => '123 abc',
            'city' => 'California',
            'phone' => '4803297930'
        ]);

        $role = Role::create(['name' => 'agent']);
        $role->givePermissionTo('can booking');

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
        
        
    }
}
