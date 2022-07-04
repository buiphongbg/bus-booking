<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoutePricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('route_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('route_id', false, true)->default(0)->index();
            $table->integer('bus_type_id', false, true)->index();
            $table->double('reg_price');
            $table->integer('holiday_id', false, true)->index();
            $table->double('special_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('route_prices');
    }
}
