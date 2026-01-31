<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    // Map ke tabel input_aspirasi
    protected $table = 'input_aspirasi';
    protected $primaryKey = 'id_pelaporan';
    public $incrementing = true;
    public $timestamps = true;

    protected $fillable = [
        'id_pelaporan',
        'siswa_id',
        'id_kategori',
        'lokasi',
        'ket',
        'judul',
        'isi',
        'gambar',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id', 'id');
    }
    
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function aspirasi()
    {
        return $this->hasOne(Aspirasi::class, 'id_aspirasi', 'id_pelaporan');
    }
}
