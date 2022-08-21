<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnChangeToIdTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->unsignedBigInteger('change_to_id')->after('seat_status')->default(0)->index();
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
            $table->dropColumn('change_to_id');
        });
    }
}
