<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->integer('id_aspirasi', false, true)->primary();
            $table->enum('status', ['Menunggu', 'Proses', 'Selesai']);
            $table->integer('id_kategori', false, true)->nullable();
            $table->integer('feedback', false, true)->nullable();
            
            $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('aspirasi');
    }
};
