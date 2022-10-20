<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnChangePriceToIdTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->unsignedInteger('change_price_to_id')->default(0)->after('change_to_id');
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
            $table->dropColumn('change_price_to_id');
        });
    }
}
