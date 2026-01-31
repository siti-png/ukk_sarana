<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('kategori')) {
            DB::statement("ALTER TABLE `kategori` MODIFY `ket_kategori` VARCHAR(255) NOT NULL;");
        }
    }

    public function down()
    {
        if (Schema::hasTable('kategori')) {
            DB::statement("ALTER TABLE `kategori` MODIFY `ket_kategori` VARCHAR(30) NOT NULL;");
        }
    }
};
