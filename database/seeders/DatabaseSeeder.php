<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin KlinikQ',
            'email' => 'admin@klinikq.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Pasien user
        $userPasien = User::create([
            'name' => 'Budi Pasien',
            'email' => 'pasien@klinikq.test',
            'password' => Hash::make('password'),
            'role' => 'pasien',
        ]);

        Pasien::create([
            'user_id' => $userPasien->id,
            'nik' => '3201010101010001',
            'nama_lengkap' => 'Budi Pasien',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Contoh No. 1',
            'no_telp' => '081234567890',
        ]);

        // Poli
        $poliUmum = Poli::create([
            'nama_poli' => 'Poli Umum',
            'deskripsi' => 'Pelayanan kesehatan umum',
        ]);

        $poliGigi = Poli::create([
            'nama_poli' => 'Poli Gigi',
            'deskripsi' => 'Pelayanan kesehatan gigi dan mulut',
        ]);

        // Dokter
        $dokter1 = Dokter::create([
            'poli_id' => $poliUmum->id,
            'nama_dokter' => 'dr. Ahmad Santoso',
            'spesialisasi' => 'Dokter Umum',
            'no_telp' => '081111111111',
        ]);

        $dokter2 = Dokter::create([
            'poli_id' => $poliGigi->id,
            'nama_dokter' => 'drg. Siti Rahayu',
            'spesialisasi' => 'Dokter Gigi',
            'no_telp' => '082222222222',
        ]);

        // Jadwal
        JadwalDokter::create([
            'dokter_id' => $dokter1->id,
            'tanggal' => now()->addDays(1)->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'kuota' => 10,
            'terisi' => 0,
        ]);

        JadwalDokter::create([
            'dokter_id' => $dokter2->id,
            'tanggal' => now()->addDays(1)->toDateString(),
            'jam_mulai' => '13:00',
            'jam_selesai' => '17:00',
            'kuota' => 8,
            'terisi' => 0,
        ]);
    }
}
