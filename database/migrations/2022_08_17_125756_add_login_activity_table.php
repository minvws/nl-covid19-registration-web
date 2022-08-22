<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLoginActivityTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('
            create table public.login_activity
            (
                user_id bigint,
                ip_address varchar(45),
                logged_in_at timestamp(0),
                logged_in_from varchar(50),
                scope varchar(50)
            );
        ');

        DB::statement('
            create index login_activity_user_id_index
                on public.login_activity (user_id);
        ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
