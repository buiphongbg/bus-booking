<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRouteHoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('route_hours', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('route_id', false, true)->default(0)->index();
            $table->time('hour');
            $table->integer('bus_type_id', false, true)->default(0)->index();
            $table->tinyInteger('quantity', false, true)->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->tinyInteger('is_holiday', false, true)->default(0)->nullable()->index();
            $table->boolean('status')->default(true);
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
        Schema::dropIfExists('route_hours');
    }
}
