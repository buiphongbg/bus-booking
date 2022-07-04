<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableListXeOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('list_xe_orders', function (Blueprint $table) {
            $table->renameColumn('tuyen_xe_id', 'tuyen_id');
            $table->integer('bus_type_id', false, true)->default(0)
                ->after('tuyen_xe_id')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('list_xe_orders', function (Blueprint $table) {
            $table->renameColumn('tuyen_id', 'tuyen_xe_id');
            $table->dropColumn('bus_type_id');
        });
    }
}
