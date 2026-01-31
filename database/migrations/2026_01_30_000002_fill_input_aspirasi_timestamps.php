<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    public function up()
    {
        DB::table('input_aspirasi')
            ->whereNull('created_at')
            ->update(['created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
    }

    public function down()
    {
        // Not reversible safely; leave as no-op.
    }
};
