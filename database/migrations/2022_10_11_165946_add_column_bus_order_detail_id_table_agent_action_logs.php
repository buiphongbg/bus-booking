<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnBusOrderDetailIdTableAgentActionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agent_action_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('bus_order_detail_id')->default(0)->after('list_bus_order_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('agent_action_logs', function (Blueprint $table) {
            $table->dropColumn('bus_order_detail_id');
        });
    }
}
