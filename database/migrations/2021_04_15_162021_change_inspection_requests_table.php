<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeInspectionRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inspection_requests', function (Blueprint $table) {
            $table->dropForeign(['requester']);
            $table->text('requester')->change();
            $table->text('request')->change();
            $table->text('response')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inspection_requests', function (Blueprint $table) {
            $table->foreign('requester')->references('email')->on('users');
            $table->string('requester')->change();
            $table->string('request')->change();
            $table->string('response')->nullable()->change();
        });
    }
}
