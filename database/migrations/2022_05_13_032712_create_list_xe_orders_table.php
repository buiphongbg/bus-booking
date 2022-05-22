<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListXeOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('list_xe_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code'); 
            $table->integer('tuyen_xe_id'); 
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
        Schema::dropIfExists('list_xe_orders');
    }
}
