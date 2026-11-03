<?php

namespace Tests\Feature;

use App\Models\Nasabah;
use App\Models\Penarikan;
use App\Models\Petugas;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetugasPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_setoran_endpoint_filters_and_paginates(): void
    {
        $petugas = $this->createPetugas();
        $nasabah = $this->createNasabah('Nasabah Cocok');
        $nasabahLain = $this->createNasabah('Nasabah Lain');

        Setoran::create([
            'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
            'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            'tgl_setoran' => '2026-11-03',
            'status' => 'selesai',
        ]);
        Setoran::create([
            'id_pengguna_nasabah' => $nasabahLain->id_pengguna_nasabah,
            'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            'tgl_setoran' => '2025-11-03',
            'status' => 'selesai',
        ]);

        $response = $this->withToken($this->tokenFor($petugas->user))
            ->getJson('/api/petugas/setoran?bulan=11&tahun=2026&id_nasabah='
                .$nasabah->id_pengguna_nasabah.'&page=1&per_page=1');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.has_more_pages', false);
    }

    public function test_petugas_penarikan_endpoint_filters_and_paginates(): void
    {
        $petugas = $this->createPetugas();
        $nasabah = $this->createNasabah('Nasabah Penarikan');

        Penarikan::create([
            'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
            'nominal' => 1000,
            'tgl_pengajuan' => '2026-11-03',
            'status' => 'pending',
        ]);
        Penarikan::create([
            'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
            'nominal' => 2000,
            'tgl_pengajuan' => '2026-11-02',
            'status' => 'disetujui',
        ]);

        $response = $this->withToken($this->tokenFor($petugas->user))
            ->getJson('/api/petugas/penarikan?bulan=11&tahun=2026'
                .'&status=PENDING&page=1&per_page=1');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'pending')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_petugas_nasabah_endpoint_searches_and_limits_page_size(): void
    {
        $petugas = $this->createPetugas();
        $this->createNasabah('Nasabah Dicari');
        $this->createNasabah('Nasabah Lain');

        $response = $this->withToken($this->tokenFor($petugas->user))
            ->getJson('/api/petugas/nasabah?keyword=Dicari&page=1&per_page=20');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama', 'Nasabah Dicari')
            ->assertJsonPath('meta.per_page', 20)
            ->assertJsonPath('meta.total', 1);
    }

    public function test_petugas_nasabah_detail_queries_transactions_by_nasabah_id(): void
    {
        $petugas = $this->createPetugas();
        $nasabah = $this->createNasabah('Nasabah Detail');
        $nasabahLain = $this->createNasabah('Nasabah Lain');

        Setoran::create([
            'id_pengguna_nasabah' => $nasabah->id_pengguna_nasabah,
            'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            'tgl_setoran' => '2026-11-03',
            'status' => 'selesai',
        ]);
        Setoran::create([
            'id_pengguna_nasabah' => $nasabahLain->id_pengguna_nasabah,
            'id_pengguna_petugas' => $petugas->id_pengguna_petugas,
            'tgl_setoran' => '2026-11-03',
            'status' => 'selesai',
        ]);

        $this->withToken($this->tokenFor($petugas->user))
            ->getJson("/api/petugas/nasabah/{$nasabah->id_pengguna_nasabah}")
            ->assertOk()
            ->assertJsonCount(1, 'data.setoran')
            ->assertJsonPath('data.setoran.0.id_pengguna_nasabah', $nasabah->id_pengguna_nasabah)
            ->assertJsonPath('meta.setoran.total', 1);
    }

    private function createPetugas(): Petugas
    {
        $user = User::factory()->create([
            'role' => 'petugas',
            'status' => 'active',
        ]);

        return Petugas::create([
            'user_id' => $user->id,
            'nama_lengkap' => $user->name,
            'no_telepon' => '081234567890',
        ]);
    }

    private function createNasabah(string $name): Nasabah
    {
        $user = User::factory()->create([
            'name' => $name,
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        return Nasabah::create([
            'user_id' => $user->id,
            'nama_lengkap' => $name,
            'no_telepon' => '081234567890',
            'saldo' => 0,
        ]);
    }

    private function tokenFor(User $user): string
    {
        return $user->createToken('test')->plainTextToken;
    }
}
