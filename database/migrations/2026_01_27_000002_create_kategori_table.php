<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->integer('id_kategori', false, true)->primary();
            $table->string('ket_kategori', 30);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kategori');
    }
};
