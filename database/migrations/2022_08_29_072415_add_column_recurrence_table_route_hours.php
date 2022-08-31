<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnRecurrenceTableRouteHours extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('route_hours', function (Blueprint $table) {
            $table->after('is_holiday', function ($table) {
                $table->string('recurrence_type', 15)->index()->nullable();
                $table->string('recurrence_value', 500)->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('route_hours', function (Blueprint $table) {
            $table->dropColumn(['recurrence_type', 'recurrence_value']);
        });
    }
}
