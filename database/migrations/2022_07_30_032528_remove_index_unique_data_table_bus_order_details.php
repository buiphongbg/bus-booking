<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveIndexUniqueDataTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->dropUnique(['bus_order_id', 'seat_id', 'route_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->unique(['bus_order_id', 'seat_id', 'route_id']);
        });
    }
}
