<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusAssignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bus_assigns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bus_order_id')->index();
            $table->integer('bus_id')->index();
            $table->integer('bus_driver_id_01')->index();
            $table->integer('bus_driver_id_02')->nullable();
            $table->time('timer', $precision = 0);
            $table->dateTime('hour_start');
            $table->integer('created_by')->index();
            $table->string('status')->default('pending');
            $table->softDeletes();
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
        Schema::dropIfExists('bus_assigns');
    }
}
