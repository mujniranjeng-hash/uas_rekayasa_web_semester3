<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiTest extends TestCase
{
    use RefreshDatabase;

    private function createPasien(): array
    {
        $user = User::factory()->create(['role' => 'pasien']);
        $pasien = Pasien::create([
            'user_id' => $user->id,
            'nik' => '3201010101010001',
            'nama_lengkap' => 'Test Pasien',
            'tanggal_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
        ]);

        return [$user, $pasien];
    }

    private function createJadwal(): JadwalDokter
    {
        $poli = Poli::create(['nama_poli' => 'Poli Umum']);
        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'dr. Test',
        ]);

        return JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '08:00',
            'jam_selesai' => '12:00',
            'kuota' => 2,
            'terisi' => 0,
        ]);
    }

    // Test 1: Login
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticatedAs($user);
    }

    // Test 2: Otorisasi role
    public function test_pasien_cannot_access_admin_poli(): void
    {
        $user = User::factory()->create(['role' => 'pasien']);

        $response = $this->actingAs($user)->get('/poli');

        $response->assertStatus(403);
    }

    // Test 3: CRUD Poli (admin)
    public function test_admin_can_create_poli(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/poli', [
            'nama_poli' => 'Poli Baru',
            'deskripsi' => 'Deskripsi',
        ]);

        $response->assertRedirect('/poli');
        $this->assertDatabaseHas('poli', ['nama_poli' => 'Poli Baru']);
    }

    // Test 4: Aturan bisnis - kuota penuh
    public function test_reservasi_fails_when_kuota_penuh(): void
    {
        [$user, $pasien] = $this->createPasien();
        $jadwal = $this->createJadwal();
        $jadwal->update(['terisi' => 2]); // penuh

        $response = $this->actingAs($user)->post('/reservasi', [
            'jadwal_dokter_id' => $jadwal->id,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('reservasi', 0);
    }

    // Test 5: API endpoint
    public function test_api_reservasi_index_returns_json(): void
    {
        [$user, $pasien] = $this->createPasien();
        $jadwal = $this->createJadwal();

        Reservasi::create([
            'pasien_id' => $pasien->id,
            'jadwal_dokter_id' => $jadwal->id,
            'dokter_id' => $jadwal->dokter_id,
            'tanggal_reservasi' => $jadwal->tanggal,
            'status' => 'menunggu',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/reservasi');

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => ['id', 'pasien', 'dokter', 'status'],
                ],
            ]);
    }
}
