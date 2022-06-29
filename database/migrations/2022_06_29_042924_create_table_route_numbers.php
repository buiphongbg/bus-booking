<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableRouteNumbers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('route_numbers', function (Blueprint $table) {
            $table->id();
            $table->integer('tuyen_hour_id', false, true)->default(0);
            $table->integer('holiday_id', false, true)->default(0)->index();
            $table->tinyInteger('quantity', false, true)->default(1);
            $table->timestamps();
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
        Schema::dropIfExists('route_numbers');
    }
}
