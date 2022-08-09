<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnRouteHourIdTableListBusOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('list_bus_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('route_hour_id')->after('route_id')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('list_bus_orders', function (Blueprint $table) {
            $table->dropColumn('route_hour_id');
        });
    }
}
