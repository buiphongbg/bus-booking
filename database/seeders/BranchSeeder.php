<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Branch::create([
            'location' => 'Văn phòng Hồ Chí Minh',
            'address' => '161 Nguyễn Cư Trinh, Quận 1',
            'city' => 'Tp Hồ Chí Minh',
            'phone' => '(028)3920 5653 - (028)3920 9665'
        ]);
    }
}
