<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->string('username', 30)->primary();
            $table->string('password', 100);
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin');
    }
};
