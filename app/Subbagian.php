<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Subbagian extends Model
{
    // Beri tahu Laravel nama tabel spesifiknya
    protected $table = 'subbagians';

    // Daftarkan kolom yang boleh diisi
    protected $fillable = [
        'nama_subbag', 'kode_klasifikasi'
    ];

    // (Opsional) Relasi balik ke tabel Users
    // Satu Subbagian bisa memiliki banyak User/Admin
    public function users()
    {
        return $this->hasMany(User::class, 'subbag_id', 'id');
    }

    // Relasi untuk menghitung jumlah arsip di subbagian (digunakan oleh Superadmin)
    public function arsips()
    {
        return $this->hasMany(Arsip::class, 'subbag_id', 'id');
    }

    // Mengambil seluruh kode klasifikasi yang terdaftar pada nama subbagian yang sama (1-to-Many)
    public function getDaftarKodeKlasifikasiAttribute()
    {
        return self::where('nama_subbag', $this->nama_subbag)
            ->whereNotNull('kode_klasifikasi')
            ->orderBy('id', 'asc')
            ->pluck('kode_klasifikasi')
            ->unique()
            ->implode(', ');
    }
}