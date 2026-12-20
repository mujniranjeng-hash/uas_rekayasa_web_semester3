<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateJadwalHarian extends Command
{
    protected $signature = 'jadwal:generate';
    protected $description = 'Generate jadwal dokter 14 hari ke depan';

    public function handle()
    {
        $this->call('db:seed', ['--class' => 'JadwalSeeder']);
        $this->info('Jadwal harian selesai digenerate.');
        return self::SUCCESS;
    }
}
