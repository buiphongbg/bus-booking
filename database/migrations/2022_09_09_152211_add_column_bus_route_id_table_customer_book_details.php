<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBusRouteIdTableCustomerBookDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_book_details', function (Blueprint $table) {
            $table->unsignedInteger('bus_route_id')->default(0)->after('list_bus_order_id')->comment('Route id of parent route');
            $table->date('date_to_start')->nullable()->after('score');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_book_details', function (Blueprint $table) {
            $table->dropColumn(['bus_route_id', 'date_to_start']);
        });
    }
}
