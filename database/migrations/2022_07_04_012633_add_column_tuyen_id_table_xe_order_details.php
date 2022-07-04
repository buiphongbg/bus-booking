<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnTuyenIdTableXeOrderDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('xe_order_details', function (Blueprint $table) {
            $table->bigInteger('tuyen_id', false, true)->default(0)->after('xe_order_id')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('xe_order_details', function (Blueprint $table) {
            $table->dropColumn('tuyen_id');
        });
    }
}
