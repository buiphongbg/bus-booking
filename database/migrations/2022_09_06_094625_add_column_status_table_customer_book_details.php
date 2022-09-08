<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnStatusTableCustomerBookDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_book_details', function (Blueprint $table) {
            $table->unsignedTinyInteger('status')->default(0)->after('note')
                ->comment('0: pending; 1: booked; 2: cancelled; 3: partially cancelled')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_book_details', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
