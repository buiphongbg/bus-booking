<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsListBusOrderIdPricePaymentMethodTableAgentActionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agent_action_logs', function (Blueprint $table) {
            $table->unsignedInteger('list_bus_order_id')->default(0)->after('agent_id')->index();
            $table->string('payment_method', 20)->after('action')->nullable();
            $table->decimal('price', 12)->after('action');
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
            $table->dropColumn(['list_bus_order_id', 'payment_method', 'price']);
        });
    }
}
