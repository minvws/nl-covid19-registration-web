<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInspectionRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        /* Previously created but can be safely dropped as it was never used. */
        Schema::dropIfExists('inspection_requests');

        Schema::create('inspection_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->string('requester');
            $table->foreign('requester')->references('email')->on('users');
            $table->string('keyid_client');
            $table->string('keyid_server');
            $table->string('request');
            $table->string('response')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('inspection_requests');
    }
}
