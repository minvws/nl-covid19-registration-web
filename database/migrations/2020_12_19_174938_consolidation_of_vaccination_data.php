<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ConsolidationOfVaccinationData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->text('registration')->after('id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('bsn');
            $table->dropColumn('serial');
            $table->dropColumn('note');
            $table->dropColumn('location');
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
            $table->dropColumn('registration');
            $table->text('bsn')->after('id');
            $table->text('serial')->after('bsn');
            $table->text('location')->after('serial');
            $table->text('note')->after('location');
            $table->foreignId('user_id')->after('note')->constrained();
        });
    }
}
