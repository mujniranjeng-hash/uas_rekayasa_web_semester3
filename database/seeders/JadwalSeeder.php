<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $dokters = Dokter::all();
        if ($dokters->isEmpty()) {
            $this->command->warn('Belum ada data dokter. Buat dokter terlebih dahulu.');
            return;
        }

        $jamSlots = [
            ['08:00', '12:00'],
            ['13:00', '16:00'],
        ];

        // Buat jadwal 14 hari ke depan (hari ini s/d 13 hari lagi)
        for ($i = 0; $i < 14; $i++) {
            $tanggal = now()->addDays($i)->toDateString();

            foreach ($dokters as $dokter) {
                foreach ($jamSlots as [$mulai, $selesai]) {
                    JadwalDokter::firstOrCreate(
                        [
                            'dokter_id' => $dokter->id,
                            'tanggal' => $tanggal,
                            'jam_mulai' => $mulai,
                            'jam_selesai' => $selesai,
                        ],
                        [
                            'kuota' => 10,
                            'terisi' => 0,
                        ]
                    );
                }
            }
        }

        $this->command->info('Jadwal dokter 14 hari ke depan berhasil dibuat.');
    }
}
