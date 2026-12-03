<?php

namespace Tests\Feature;

use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class NasabahPasswordSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_nasabah_sees_password_setup_form_until_password_is_created(): void
    {
        $user = $this->createNasabahUser();

        $this->actingAs($user)
            ->get(route('nasabah.profil'))
            ->assertOk()
            ->assertSeeText('Buat password untuk keamanan akun Anda.')
            ->assertSee('name="password_baru"', false)
            ->assertDontSee('id="password_lama"', false);

        $this->from(route('nasabah.profil'))
            ->put(route('nasabah.profil.ganti-password'), [
                'password_baru' => 'password-baru-123',
                'password_baru_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect(route('nasabah.profil'))
            ->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('password-baru-123', $user->password));

        $this->actingAs($user)
            ->get(route('nasabah.profil'))
            ->assertSee('id="password_lama"', false)
            ->assertSeeText('Simpan Password');
    }

    public function test_google_nasabah_cannot_create_password_with_mismatched_confirmation(): void
    {
        $user = $this->createNasabahUser();

        $this->from(route('nasabah.profil'))
            ->actingAs($user)
            ->put(route('nasabah.profil.ganti-password'), [
                'password_baru' => 'password-baru-123',
                'password_baru_confirmation' => 'password-berbeda',
            ])
            ->assertRedirectBackWithErrors(['password_baru']);

        $this->assertNull($user->fresh()->password);
    }

    public function test_unverified_passwordless_user_cannot_create_password(): void
    {
        $user = $this->createNasabahUser(emailVerified: false);

        $this->actingAs($user)
            ->put(route('nasabah.profil.ganti-password'), [
                'password_baru' => 'password-baru-123',
                'password_baru_confirmation' => 'password-baru-123',
            ])
            ->assertForbidden();

        $this->assertNull($user->fresh()->password);
    }

    public function test_nasabah_with_password_must_provide_current_password_to_change_it(): void
    {
        $user = $this->createNasabahUser(password: Hash::make('password-lama-123'));

        $this->actingAs($user)
            ->put(route('nasabah.profil.ganti-password'), [
                'password_baru' => 'password-baru-123',
                'password_baru_confirmation' => 'password-baru-123',
            ])
            ->assertSessionHasErrors(['password_lama']);

        $this->assertTrue(Hash::check('password-lama-123', $user->fresh()->password));
    }

    private function createNasabahUser(
        ?string $password = null,
        bool $emailVerified = true,
        ?string $googleId = 'google-account-id'
    ): User {
        $user = User::factory()->create([
            'password' => $password,
            'google_id' => $googleId,
            'email_verified_at' => $emailVerified ? now() : null,
            'role' => 'nasabah',
            'status' => 'active',
        ]);

        Nasabah::create([
            'user_id' => $user->id,
            'nama_lengkap' => $user->name,
            'no_telepon' => null,
            'saldo' => 0,
        ]);

        return $user;
    }
}
