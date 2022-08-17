<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableLockBusOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lock_bus_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('route_hour_id')->index();
            $table->unsignedBigInteger('bus_route_id')->index();
            $table->date('date_to_start')->index();
            $table->unsignedInteger('bus_type_id');
            $table->unsignedTinyInteger('bus_index');
            $table->timestamps();
            $table->softDeletes();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lock_bus_orders');
    }
}
