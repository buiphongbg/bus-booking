<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTuyenPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tuyen_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('tuyen_id');
            $table->integer('bus_type_id');
            $table->double('reg_price');
            //$table->integer('holiday_id');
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
        Schema::dropIfExists('tuyen_prices');
    }
}
