<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableAgentActionLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agent_action_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('agent_id', false, true)->default(0)->index();
            $table->bigInteger('route_id', false, true)->default(0)->index();
            $table->string('seat_id', 20)->index();
            $table->string('action', 150)->index();
            $table->timestamps();
            $table->engine = 'InnoDB';
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('agent_action_logs');
    }
}
