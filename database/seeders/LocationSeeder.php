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
                'code' => 'HCM',
                'name' => 'Tp Hồ Chí Minh',
                'loc_id' => 1,
                'address' => 'QL13, Phường 26, Bình Thạnh, Thành phố Hồ Chí Minh, Việt Nam',
                'city' => 'Hồ Chí Minh',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'PT',
                'name' => 'Phan Thiết',
                'loc_id' => 2,
                'address' => 'Location phanthiet',
                'city' => 'Phan Thiết',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'MN',
                'name' => 'Mũi Né',
                'loc_id' => 2,
                'address' => 'Locaction Muine',
                'city' => 'Phan Thiết',
                'main' => false,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'DK',
                'name' => 'Diên Khánh',
                'loc_id' => 3,
                'address' => 'Khánh Hòa Việt Nam',
                'city' => 'Khánh Hòa',
                'main' => false,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'NT',
                'name' => 'TP. Nha Trang',
                'loc_id' => 3,
                'address' => 'Khánh Hòa, Việt Nam',
                'city' => 'Khánh Hòa',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'TH',
                'name' => 'Tuy Hoa',
                'loc_id' => 4,
                'address' => 'Tuy Hoa',
                'city' => 'Tuy Hoa',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'QN',
                'name' => 'Quy Nhon',
                'loc_id' => 5,
                'address' => 'Quy Nhon',
                'city' => 'Quy Nhon',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'QNG',
                'name' => 'Quãng Ngãi',
                'loc_id' => 6,
                'address' => 'Quãng Ngãi',
                'city' => 'Quãng Ngãi',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ],
            [
                'code' => 'DN',
                'name' => 'Đà Nẵng',
                'loc_id' => 7,
                'address' => 'Đà Nẵng',
                'city' => 'Đà Nẵng',
                'main' => true,
                'created_at' => Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon::now()->toDateTimeString()
            ]
        ]);
    }
}
