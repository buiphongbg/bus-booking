<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatisticColumnsTableCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('recent_act', 50)->nullable()->after('last_reset_score');
            $table->unsignedInteger('last_agent_id')->default(0)->after('last_reset_score');
            $table->unsignedTinyInteger('recent_seats')->default(0)->after('last_reset_score');
            $table->unsignedInteger('recent_route_id')->default(0)->after('last_reset_score');
            $table->dateTime('recent_order_at')->nullable()->after('last_reset_score');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['last_agent_id', 'recent_order_at', 'recent_seats', 'recent_route_id']);
        });
    }
}
