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
            'code' => 'SG',
            'name' => 'Hồ Chí Minh',
            'loc_id' => 1,
            'address' => '161 Nguyễn Cư Trinh, Quận 1',
            'city' => 'Tp Hồ Chí Minh',
            'phone' => '(028)3920 5653 - (028)3920 9665'
        ]);

        Location::create([
            'code' => 'PT',
            'name' => 'Phan Thiết',
            'loc_id' => 2,
            'address' => '133 Tôn Đức Thắng',
            'city' => 'Tp Phan Thiết',
            'phone' => '(0252) 3833 277 - (0252) 3833 270 - (0252) 3847 560'
        ]);

        Location::create([
            'code' => 'MN',
            'name' => 'Mũi Né',
            'loc_id' => 2,
            'main' => false,
            'address' => '16 Huỳnh Tấn Phát',
            'city' => 'Tp Phan Thiết',
            'phone' => '(0252) 3833 277 - (0252) 3833 270 - (0252) 3847 560'
        ]);

        Location::create([
            'code' => 'DK',
            'name' => 'Diên Khánh',
            'loc_id' => 3,
            'main' => false,
            'address' => '175 Lac Long Quan',
            'city' => 'Huyện Diên Khánh',
            'phone' => '(0258) 3850 925 - (0258) 3850 042'
        ]);

        Location::create([
            'code' => 'NT',
            'name' => 'Nha Trang',
            'loc_id' => 3,
            'address' => '14A Trần Hưng Đạo',
            'city' => 'Tp Nha Trang',
            'phone' => '(0258) 3527 525 - (0258) 3522 373'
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
