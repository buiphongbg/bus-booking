<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCustomerStatistics extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_statistics', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('customer_id', false, true)->default(0)->index();
            $table->unsignedInteger('total_booked_count')->default(0);
            $table->unsignedInteger('number_of_offers')->default(0);
            $table->unsignedInteger('booking_count')->default(0);
            $table->dateTime('last_order_time')->nullable();
            $table->unsignedBigInteger('last_book_detail_id')->default(0);
            $table->string('last_act', 50)->nullable();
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
        Schema::dropIfExists('customer_statistics');
    }
}
