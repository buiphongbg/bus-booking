<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCustomerBookDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_book_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('customer_id', false, true)->default(0)->index();
            $table->string('payment_method', 50)->nullable()->index();
            $table->integer('created_by', false, true)->default(0)->index();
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
        Schema::dropIfExists('customer_book_details');
    }
}
