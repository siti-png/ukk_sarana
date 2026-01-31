<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Update kelas format from "X TKJ 1" to "10", etc.
        DB::table('siswas')->whereRaw("kelas LIKE 'X%'")->update(['kelas' => '10']);
        DB::table('siswas')->whereRaw("kelas LIKE 'XI%'")->update(['kelas' => '11']);
        DB::table('siswas')->whereRaw("kelas LIKE 'XII%'")->update(['kelas' => '12']);
    }

    public function down()
    {
        // Revert changes if needed
        // This would be complex, so leaving empty for now
    }
};
