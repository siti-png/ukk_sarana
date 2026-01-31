<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('pengaduans')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengaduans', 'gambar')) {
                    $table->string('gambar')->nullable()->after('isi');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('pengaduans')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                if (Schema::hasColumn('pengaduans', 'gambar')) {
                    $table->dropColumn('gambar');
                }
            });
        }
    }
};
