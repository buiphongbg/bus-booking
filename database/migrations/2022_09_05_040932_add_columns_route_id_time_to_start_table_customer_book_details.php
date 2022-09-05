<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsRouteIdTimeToStartTableCustomerBookDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_book_details', function (Blueprint $table) {
            $table->unsignedInteger('route_id')->default(0)->after('list_bus_order_id');
            $table->time('time_to_start')->nullable()->after('payment_method');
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
            $table->dropColumn(['route_id', 'time_to_start']);
        });
    }
}
