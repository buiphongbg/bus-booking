<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsTableAgents extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->after('phone', function ($table) {
                $table->date('dob')->nullable();
                $table->string('identity_number', 20)->nullable();
                $table->string('emergency_contact', 20)->nullable();
                $table->string('address', 250)->nullable();
                $table->date('start_date')->nullable();
                $table->unsignedInteger('location_id')->default(0);
                $table->unsignedTinyInteger('status')->default(1)->comment('1: active; 0: inactive')->index();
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
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn(['dob', 'identity_number', 'emergency_contact', 'address', 'start_date', 'location_id',
                'status']);
        });
    }
}
