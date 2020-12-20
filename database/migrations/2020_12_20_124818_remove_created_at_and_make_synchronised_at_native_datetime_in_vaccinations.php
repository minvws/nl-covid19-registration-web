<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveCreatedAtAndMakeSynchronisedAtNativeDatetimeInVaccinations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dropColumn('synchronised_at');
            $table->dropColumn('created_at');
        });
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dateTime('synchronised_at')->nullable()->after('keyid_client');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dropColumn('synchronised_at');
        });
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->text('created_at')->after('keyid_client');
            $table->text('synchronised_at')->nullable()->after('created_at');
        });
    }
}
