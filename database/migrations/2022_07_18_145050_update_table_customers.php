<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Schema::table('customers', function (Blueprint $table) {
        //     $table->dropColumn('vip_id');
        //     $table->string('vip_number', 100)->nullable()->after('personal_id');
        //     $table->integer('booked_count', false, true)->default(0)->after('email')->index();
        //     $table->date('dob')->nullable()->after('email');
        //     $table->string('alt_phone', 20)->after('phone');
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('customers', function (Blueprint $table) {
        //     $table->dropColumn(['vip_number', 'booked_count', 'dob', 'alt_phone']);
        //     $table->string('vip_id', 255)->nullable()->after('personal_id');
        // });
    }
}
