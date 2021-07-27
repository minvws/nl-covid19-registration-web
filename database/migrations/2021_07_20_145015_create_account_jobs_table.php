<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->string("email");
            $table->json("response_data")->nullable();
            $table->date("resolved_at")->nullable();
            $table->enum("user_table", [
                "administrators",
                "registrants"
            ]);
            $table->enum("job_type", [
                "reset_credentials",
                "deactivate"
            ]);
            $table->boolean("failed")->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('account_jobs');
    }
}
