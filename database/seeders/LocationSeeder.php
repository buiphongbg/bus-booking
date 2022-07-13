<?php

namespace Database\Seeders;

use App\Models\Location;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Location::insert([
            [
                'code' => 'BXMDHCM',
                'name' => 'Bến xe Miền Đông',
                'loc_id' => 1002,
                'address' => 'QL13, Phường 26, Bình Thạnh, Thành phố Hồ Chí Minh, Việt Nam',
                'city' => 'Hồ Chí Minh',
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'TPBRVT',
                'name' => 'TP. Bà Rịa',
                'loc_id' => 1003,
                'address' => 'Bà Rịa - Vũng Tàu Việt Nam',
                'city' => 'Bà Rịa - Vũng Tàu',
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'TPPT',
                'name' => 'TP. Phan Thiết',
                'loc_id' => 1004,
                'address' => 'Bình Thuận Việt Nam',
                'city' => 'Bình Thuận',
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'TPCR',
                'name' => 'TP. Cam Ranh',
                'loc_id' => 1005,
                'address' => 'Khánh Hòa Việt Nam',
                'city' => 'Khánh Hòa',
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'TPNT',
                'name' => 'TP. Nha Trang',
                'loc_id' => 1006,
                'address' => 'Khánh Hòa, Việt Nam',
                'city' => 'Khánh Hòa',
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ]
        ]);
    }
}
