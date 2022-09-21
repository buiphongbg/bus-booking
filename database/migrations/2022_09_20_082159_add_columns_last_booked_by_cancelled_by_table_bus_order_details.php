<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsLastBookedByCancelledByTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->unsignedInteger('last_booked_by')->default(0)->after('created_by');
            $table->unsignedInteger('cancelled_by')->default(0)->after('created_by');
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
            $table->dropColumn(['last_booked_by', 'cancelled_by']);
        });
    }
}
