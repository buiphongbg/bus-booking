<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Branch;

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
        Permission::create(['name' => 'can branches']);
        // Permission::create(['name' => 'delete articles']);
        // Permission::create(['name' => 'publish articles']);
        Permission::create(['name' => 'can booking']);

        // create roles and assign created permissions

        // this can be done as separate statements
        $role = Role::create(['name' => 'agent']);
        $role->givePermissionTo('can booking');
        $manager = User::create([
            'name' => 'Agent 01',
            'email' => 'agent_01@gmail.com',
            'password' => bcrypt('123456'),
        ]);
        $manager->assignRole($role);
        
        // or may be done by chaining
        $role = Role::create(['name' => 'manager'])
            ->givePermissionTo(['can users', 'can bus_drivers', 'can branches']);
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

        Branch::create([
            'location' => 'Văn phòng Hồ Chí Minh',
            'address' => '161 Nguyễn Cư Trinh, Quận 1',
            'city' => 'Tp Hồ Chí Minh',
            'phone' => '(028)3920 5653 - (028)3920 9665'
        ]);
        
    }
}
