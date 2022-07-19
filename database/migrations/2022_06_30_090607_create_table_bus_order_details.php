<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bus_order_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('bus_order_id', false, true)->default(0)->index();
            $table->bigInteger('route_id', false, true)->default(0)->index();
            $table->string('seat_id', 50)->nullable()->index();
            $table->tinyInteger('midpoint_count', false, true)->default(0);
            $table->bigInteger('customer_book_id', false, true)->default(0)->index();
            $table->time('time_to_start')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->enum('seat_status', ['hold', 'confirm', 'complete'])->index();
            $table->integer('created_by', false, true)->default(0)->index();
            $table->timestamps();
            $table->unique(['bus_order_id', 'seat_id', 'route_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bus_order_details');
    }
}
