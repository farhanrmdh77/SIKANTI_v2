<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema; // Tambahkan ini untuk memanggil Schema

class SubbagianSeeder extends Seeder
{
    public function run()
    {
        // 1. Matikan sementara pengecekan Foreign Key
        Schema::disableForeignKeyConstraints();

        // 2. Kosongkan tabel
        DB::table('subbagians')->truncate();

        // 3. Masukkan data Kode Klasifikasi per Subbagian berdasarkan pedoman terbaru BPK
        // ID 1-6 dipertahankan sebagai ID utama masing-masing Subbagian (relasi users, kategoris, arsips)
        $now = now();
        DB::table('subbagians')->insert([
            // ID Utama 1-6
            [
                'id' => 1,
                'nama_subbag' => 'SDM',
                'kode_klasifikasi' => 'KP',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'nama_subbag' => 'Keuangan',
                'kode_klasifikasi' => 'KU',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'nama_subbag' => 'Hukum',
                'kode_klasifikasi' => 'HK',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'nama_subbag' => 'Humas dan TU Kalan',
                'kode_klasifikasi' => 'HM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'nama_subbag' => 'Umum & IT',
                'kode_klasifikasi' => 'UM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 6,
                'nama_subbag' => 'Pemeriksa',
                'kode_klasifikasi' => 'PM',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Kode Klasifikasi Tambahan per Subbagian (Pedoman Terbaru)
            [
                'id' => 7,
                'nama_subbag' => 'SDM',
                'kode_klasifikasi' => 'DL',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 8,
                'nama_subbag' => 'SDM',
                'kode_klasifikasi' => 'OR',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 9,
                'nama_subbag' => 'Keuangan',
                'kode_klasifikasi' => 'PR',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 10,
                'nama_subbag' => 'Humas dan TU Kalan',
                'kode_klasifikasi' => 'TU',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 11,
                'nama_subbag' => 'Umum & IT',
                'kode_klasifikasi' => 'TI',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 12,
                'nama_subbag' => 'Umum & IT',
                'kode_klasifikasi' => 'PL',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 13,
                'nama_subbag' => 'Umum & IT',
                'kode_klasifikasi' => 'KA',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 14,
                'nama_subbag' => 'Pemeriksa',
                'kode_klasifikasi' => 'PW',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 4. Nyalakan kembali pengecekan Foreign Key agar database kembali aman
        Schema::enableForeignKeyConstraints();
    }
}