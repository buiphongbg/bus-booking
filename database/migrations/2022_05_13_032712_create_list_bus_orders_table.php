<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListBusOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('list_bus_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->integer('route_id', false, true)->default(0)->index();
            $table->integer('bus_type_id', false, true)->default(0)->index();
            $table->date('ngay_khoi_hanh');
            $table->integer('pos_midpoint');
            $table->integer('quantity')->default(1);
            $table->integer('created_by');
            $table->enum('status', ['pending', 'finish'])->default('pending');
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
        Schema::dropIfExists('list_bus_orders');
    }
}
