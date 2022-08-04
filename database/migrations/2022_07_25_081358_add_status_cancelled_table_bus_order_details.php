<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddStatusCancelledTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE bus_order_details MODIFY COLUMN seat_status ENUM('hold', 'confirm', 'complete', 'cancelled')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE bus_order_details MODIFY COLUMN seat_status ENUM('hold', 'confirm', 'complete')");
    }
}
