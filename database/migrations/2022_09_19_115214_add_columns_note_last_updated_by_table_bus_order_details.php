<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsNoteLastUpdatedByTableBusOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->string('note', 500)->after('seat_status')->nullable();
            $table->unsignedInteger('last_updated_by')->default(0)->after('created_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bus_order_details', function (Blueprint $table) {
            $table->dropColumn(['note', 'last_updated_by']);
        });
    }
}
