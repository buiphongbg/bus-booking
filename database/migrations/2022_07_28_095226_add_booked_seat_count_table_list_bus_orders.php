<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBookedSeatCountTableListBusOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('list_bus_orders', function (Blueprint $table) {
            $table->tinyInteger('booked_seats', false, true)->default(0)->after('quantity');
            $table->tinyInteger('reserved_seats', false, true)->default(0)->after('quantity');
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
            $table->dropColumn(['booked_seats', 'reserved_seats']);
        });
    }
}
