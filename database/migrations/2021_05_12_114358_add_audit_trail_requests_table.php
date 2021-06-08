<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAuditTrailRequestsTable extends Migration
{
    /** 
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('audit_trail_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->text('requester')->constrained('users');
            $table->string('public_key');
            $table->text('registration');
            $table->string('keyid_client');
            $table->string('keyid_server');
            $table->text('response')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('audit_trail_requests');
    }
}
