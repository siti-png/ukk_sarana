<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update kelas menjadi XII RPL 1 atau XII RPL 2 secara bergantian
        $siswas = DB::table('siswa')->get();
        $counter = 1;
        
        foreach ($siswas as $siswa) {
            $kelas = ($counter % 2 == 1) ? 'XII RPL 1' : 'XII RPL 2';
            DB::table('siswa')
                ->where('id', $siswa->id)
                ->update(['kelas' => $kelas]);
            $counter++;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reset kelas ke nilai original (opsional)
        DB::table('siswa')->update(['kelas' => NULL]);
    }
};
