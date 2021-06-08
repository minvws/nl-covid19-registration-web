<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPageToAuditTrailRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('audit_trail_requests', function (Blueprint $table) {
            $table->integer('request_offset')->default(0);
            $table->foreignUuid('parent_id')->nullable()->constrained('audit_trail_requests');
            $table->foreignUuid('aggregate_id')->nullable()->constrained('audit_trail_requests');
            $table->datetime('start_date')->nullable();
            $table->datetime('end_date')->nullable();
            $table->enum('request_type', ["registrant", "person", "organisation", "aggregate"]);
            $table->boolean('is_aggregate')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('audit_trail_requests', function (Blueprint $table) {
            //
        });
    }
}
