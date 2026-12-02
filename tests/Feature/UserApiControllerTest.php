<?php

namespace Tests\Feature;

use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserApiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_nasabah_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'nasabah',
            'status' => 'active',
        ]);
        $nasabah = Nasabah::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Nasabah Test',
            'no_telepon' => '081234567890',
            'saldo' => 0,
        ]);

        $response = $this->actingAs($user, 'sanctum')->post(
            "/api/nasabah/{$nasabah->id_pengguna_nasabah}/foto-profil",
            ['foto_profil' => UploadedFile::fake()->image('profil.jpg')]
        );

        $response->assertOk();
        $response->assertJsonPath(
            'data.foto_profil_url',
            asset('storage/'.$response->json('data.foto_profil'))
        );

        $nasabah->refresh();
        $this->assertSame($response->json('data.foto_profil'), $nasabah->foto_profil);
        Storage::disk('public')->assertExists($nasabah->foto_profil);
    }

    public function test_profile_photo_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => 'nasabah',
            'status' => 'active',
        ]);
        $nasabah = Nasabah::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Nasabah Test',
            'no_telepon' => '081234567890',
            'saldo' => 0,
        ]);

        $response = $this->actingAs($user, 'sanctum')->post(
            "/api/nasabah/{$nasabah->id_pengguna_nasabah}/foto-profil",
            ['foto_profil' => UploadedFile::fake()->create('dokumen.txt', 1, 'text/plain')]
        );

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['foto_profil']);
        $this->assertNull($nasabah->fresh()->foto_profil);
    }

    public function test_profile_photo_upload_returns_not_found_for_unknown_nasabah(): void
    {
        $user = User::factory()->create([
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->post('/api/nasabah/999/foto-profil');

        $response->assertNotFound();
    }
}
