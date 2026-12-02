<?php

namespace Tests\Feature;

use App\Models\Petugas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_petugas_api_login_returns_a_sanctum_token(): void
    {
        $user = User::factory()->create([
            'name' => 'Petugas Test',
            'email' => 'petugas.test@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'status' => 'active',
        ]);

        Petugas::create([
            'user_id' => $user->id,
            'nama_lengkap' => $user->name,
            'no_telepon' => '081234567890',
        ]);

        $response = $this->withHeader('Accept', 'application/json')
            ->postJson('/api/login', [
                'email' => $user->email,
                'password' => 'password',
            ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Login berhasil.')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'petugas')
            ->assertJsonStructure(['token', 'user' => ['id', 'role']]);

        $this->withToken($response->json('token'))
            ->getJson('/api/petugas/dashboard')
            ->assertOk()
            ->assertJsonPath(
                'data.id_pengguna_petugas',
                $user->petugas->id_pengguna_petugas
            );
    }

    public function test_non_petugas_cannot_access_petugas_api(): void
    {
        $user = User::factory()->create([
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/petugas/dashboard')
            ->assertForbidden();
    }
}
