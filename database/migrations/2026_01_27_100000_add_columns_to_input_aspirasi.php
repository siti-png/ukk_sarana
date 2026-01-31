<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Menambahkan kolom tambahan ke input_aspirasi untuk menyimpan data aspirasi
        if (Schema::hasTable('input_aspirasi')) {
            Schema::table('input_aspirasi', function (Blueprint $table) {
                if (!Schema::hasColumn('input_aspirasi', 'judul')) {
                    $table->string('judul', 100)->nullable()->after('ket');
                }
                if (!Schema::hasColumn('input_aspirasi', 'isi')) {
                    $table->text('isi')->nullable()->after('judul');
                }
                if (!Schema::hasColumn('input_aspirasi', 'gambar')) {
                    $table->string('gambar', 255)->nullable()->after('isi');
                }
                if (!Schema::hasColumn('input_aspirasi', 'status')) {
                    $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu')->after('id_kategori');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('input_aspirasi')) {
            Schema::table('input_aspirasi', function (Blueprint $table) {
                if (Schema::hasColumn('input_aspirasi', 'judul')) {
                    $table->dropColumn('judul');
                }
                if (Schema::hasColumn('input_aspirasi', 'isi')) {
                    $table->dropColumn('isi');
                }
                if (Schema::hasColumn('input_aspirasi', 'gambar')) {
                    $table->dropColumn('gambar');
                }
                if (Schema::hasColumn('input_aspirasi', 'status')) {
                    $table->dropColumn('status');
                }
            });
        }
    }
};
