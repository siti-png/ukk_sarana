<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Make sure the table exists before running the statement
        if (Schema::hasTable('kategori')) {
            // Drop foreign keys that reference kategori.id_kategori so we can modify the column
            if (Schema::hasTable('aspirasi') && Schema::hasColumn('aspirasi', 'id_kategori')) {
                Schema::table('aspirasi', function (Blueprint $table) {
                    $table->dropForeign(['id_kategori']);
                });
            }

            if (Schema::hasTable('input_aspirasi') && Schema::hasColumn('input_aspirasi', 'id_kategori')) {
                Schema::table('input_aspirasi', function (Blueprint $table) {
                    $table->dropForeign(['id_kategori']);
                });
            }

            // Modify the column to be unsigned, not null and auto-increment
            DB::statement('ALTER TABLE `kategori` MODIFY `id_kategori` INT UNSIGNED NOT NULL AUTO_INCREMENT;');

            // Recreate the foreign keys
            if (Schema::hasTable('aspirasi') && Schema::hasColumn('aspirasi', 'id_kategori')) {
                Schema::table('aspirasi', function (Blueprint $table) {
                    $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('set null');
                });
            }

            if (Schema::hasTable('input_aspirasi') && Schema::hasColumn('input_aspirasi', 'id_kategori')) {
                Schema::table('input_aspirasi', function (Blueprint $table) {
                    $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('set null');
                });
            }
        }
    }

    public function down()
    {
        if (Schema::hasTable('kategori')) {
            // Drop foreign keys before reverting
            if (Schema::hasTable('aspirasi') && Schema::hasColumn('aspirasi', 'id_kategori')) {
                Schema::table('aspirasi', function (Blueprint $table) {
                    $table->dropForeign(['id_kategori']);
                });
            }

            if (Schema::hasTable('input_aspirasi') && Schema::hasColumn('input_aspirasi', 'id_kategori')) {
                Schema::table('input_aspirasi', function (Blueprint $table) {
                    $table->dropForeign(['id_kategori']);
                });
            }

            // Remove AUTO_INCREMENT (revert to previous definition)
            DB::statement('ALTER TABLE `kategori` MODIFY `id_kategori` INT UNSIGNED NOT NULL;');

            // Recreate foreign keys (original behavior)
            if (Schema::hasTable('aspirasi') && Schema::hasColumn('aspirasi', 'id_kategori')) {
                Schema::table('aspirasi', function (Blueprint $table) {
                    $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('set null');
                });
            }

            if (Schema::hasTable('input_aspirasi') && Schema::hasColumn('input_aspirasi', 'id_kategori')) {
                Schema::table('input_aspirasi', function (Blueprint $table) {
                    $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('set null');
                });
            }
        }
    }
};
