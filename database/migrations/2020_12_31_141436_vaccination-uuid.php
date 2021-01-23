<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class VaccinationUuid extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('CREATE EXTENSION IF NOT EXISTS "pgcrypto";');
        # enable uuid extension
        DB::statement('CREATE EXTENSION IF NOT EXISTS "uuid-ossp";');

        # Remove old pk
        DB::statement('ALTER TABLE vaccinations DROP CONSTRAINT vaccinations_pkey;');
        DB::statement('ALTER TABLE vaccinations DROP COLUMN "id";');

        # Add uuid column and update current rows with uuid
        DB::statement('ALTER TABLE vaccinations ADD COLUMN id UUID');
        DB::statement('ALTER TABLE vaccinations ALTER COLUMN id SET DEFAULT uuid_generate_v4();');
        DB::statement('UPDATE vaccinations SET id = gen_random_uuid();');

        # Set PK
        DB::statement('ALTER TABLE vaccinations ADD PRIMARY KEY (id);');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dropPrimary('id');
            $table->dropColumn('id');
        });
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->id();
        });
    }
}
