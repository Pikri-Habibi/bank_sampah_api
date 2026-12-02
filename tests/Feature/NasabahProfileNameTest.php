<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class NasabahProfileNameTest extends TestCase
{
    use RefreshDatabase;

    public function test_nasabah_can_change_name_and_form_reopens_after_30_days(): void
    {
        $this->travelTo(Carbon::parse('2026-01-01 12:00:00'));
        $user = $this->createNasabahUser();

        $this->actingAs($user)
            ->from(route('nasabah.profil'))
            ->put(route('nasabah.profil.ganti-nama'), [
                'nama_lengkap' => 'Nama Baru',
            ])
            ->assertRedirect(route('nasabah.profil'))
            ->assertSessionHas('success_name', 'Nama berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('2026-01-01 12:00:00', $user->name_changed_at->format('Y-m-d H:i:s'));
        $this->assertSame('Nama Baru', $user->nasabah()->firstOrFail()->nama_lengkap);

        $this->actingAs($user)
            ->get(route('nasabah.profil'))
            ->assertSeeText('Anda dapat mengubah nama kembali pada 31/01/2026 12:00.')
            ->assertDontSee('name="nama_lengkap"', false);

        $this->travelTo(Carbon::parse('2026-01-31 12:00:00'));

        $this->actingAs($user)
            ->get(route('nasabah.profil'))
            ->assertSee('name="nama_lengkap"', false);
    }

    public function test_nasabah_cannot_change_name_again_before_30_days(): void
    {
        $this->travelTo(Carbon::parse('2026-01-30 12:00:00'));
        $user = $this->createNasabahUser(Carbon::parse('2026-01-01 12:00:00'));

        $this->actingAs($user)
            ->from(route('nasabah.profil'))
            ->put(route('nasabah.profil.ganti-nama'), [
                'nama_lengkap' => 'Nama Lain',
            ])
            ->assertRedirect(route('nasabah.profil'))
            ->assertSessionHasErrorsIn('nameUpdate', ['nama_lengkap']);

        $user->refresh();
        $this->assertSame('Nama Awal', $user->name);
        $this->assertSame('2026-01-01 12:00:00', $user->name_changed_at->format('Y-m-d H:i:s'));
        $this->assertSame('Nama Awal', $user->nasabah()->firstOrFail()->nama_lengkap);
    }

    public function test_nasabah_cannot_submit_an_empty_name(): void
    {
        $user = $this->createNasabahUser();

        $this->actingAs($user)
            ->from(route('nasabah.profil'))
            ->put(route('nasabah.profil.ganti-nama'), [
                'nama_lengkap' => '   ',
            ])
            ->assertRedirect(route('nasabah.profil'))
            ->assertSessionHasErrorsIn('nameUpdate', ['nama_lengkap']);

        $user->refresh();
        $this->assertSame('Nama Awal', $user->name);
        $this->assertNull($user->name_changed_at);
    }

    public function test_api_cannot_bypass_name_change_cooldown(): void
    {
        $this->travelTo(Carbon::parse('2026-01-30 12:00:00'));
        $user = $this->createNasabahUser(Carbon::parse('2026-01-01 12:00:00'));
        $nasabah = $user->nasabah()->firstOrFail();

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/nasabah/'.$nasabah->getKey().'/profil', [
                'nama_lengkap' => 'Nama Lain',
                'email' => $user->email,
                'no_telepon' => '08123456789',
            ])
            ->assertStatus(422)
            ->assertJsonPath(
                'errors.nama_lengkap.0',
                'Nama hanya dapat diubah kembali setelah jeda 30 hari.'
            );

        $user->refresh();
        $this->assertSame('Nama Awal', $user->name);
        $this->assertSame('Nama Awal', $user->nasabah()->firstOrFail()->nama_lengkap);
    }

    public function test_api_profile_update_starts_the_name_change_cooldown(): void
    {
        $this->travelTo(Carbon::parse('2026-01-01 12:00:00'));
        $user = $this->createNasabahUser();
        $nasabah = $user->nasabah()->firstOrFail();

        $this->actingAs($user, 'sanctum')
            ->putJson('/api/nasabah/'.$nasabah->getKey().'/profil', [
                'nama_lengkap' => 'Nama API',
                'email' => $user->email,
                'no_telepon' => '08123456789',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama API', $user->name);
        $this->assertSame('2026-01-01 12:00:00', $user->name_changed_at->format('Y-m-d H:i:s'));
        $this->assertSame('Nama API', $user->nasabah()->firstOrFail()->nama_lengkap);
    }

    private function createNasabahUser(?Carbon $nameChangedAt = null): User
    {
        $user = User::factory()->create([
            'name' => 'Nama Awal',
            'name_changed_at' => $nameChangedAt,
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        $user->nasabah()->create([
            'nama_lengkap' => 'Nama Awal',
            'no_telepon' => '08123456789',
            'saldo' => 0,
        ]);

        return $user;
    }
}
