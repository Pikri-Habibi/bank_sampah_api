<?php

namespace Tests\Feature;

use App\Mail\EmailOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetOtpTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_password_reset_request_sends_a_hashed_six_digit_otp(): void
    {
        $user = User::factory()->create([
            'email' => 'nasabah@example.test',
            'status' => 'active',
        ]);
        Mail::fake();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.reset', ['email' => $user->email]));

        $storedOtp = DB::table('email_otps')->where('email', $user->email)->first();
        $mail = Mail::sent(EmailOtp::class)->first();

        $this->assertNotNull($storedOtp);
        $this->assertSame(0, $storedOtp->attempts);
        $this->assertTrue(Hash::check($mail->code, $storedOtp->otp));
        $this->assertSame(6, strlen($mail->code));
        Mail::assertSentTimes(EmailOtp::class, 1);
    }

    public function test_password_reset_request_observes_the_sixty_second_resend_cooldown(): void
    {
        $user = User::factory()->create([
            'email' => 'cooldown@example.test',
            'status' => 'active',
        ]);
        Mail::fake();
        $this->freezeTime();

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk();
        $this->travel(59)->seconds();

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertStatus(429);
        $this->travel(1)->seconds();
        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk();

        Mail::assertSentTimes(EmailOtp::class, 2);
    }

    public function test_api_password_reset_verifies_otp_changes_password_and_revokes_tokens(): void
    {
        $user = User::factory()->create([
            'email' => 'api-reset@example.test',
            'password' => 'old-password',
            'status' => 'active',
        ]);
        $user->createToken('mobile-one');
        $user->createToken('mobile-two');
        Mail::fake();

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk();
        $code = Mail::sent(EmailOtp::class)->first()->code;

        $this->postJson('/api/verify-otp', [
            'email' => $user->email,
            'otp' => $code,
        ])->assertOk();

        $this->postJson('/api/reset-password', [
            'email' => $user->email,
            'otp' => $code,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ])->assertOk()
            ->assertJsonPath('message', 'Password berhasil diubah.');

        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseMissing('email_otps', ['email' => $user->email]);
    }

    public function test_api_rejects_expired_otp_with_422_and_removes_it(): void
    {
        $user = User::factory()->create([
            'email' => 'expired@example.test',
            'status' => 'active',
        ]);
        Mail::fake();
        $this->freezeTime();

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk();
        $code = Mail::sent(EmailOtp::class)->first()->code;
        $this->travel(10)->minutes();

        $this->postJson('/api/verify-otp', [
            'email' => $user->email,
            'otp' => $code,
        ])->assertUnprocessable();

        $this->assertDatabaseMissing('email_otps', ['email' => $user->email]);
    }

    public function test_api_returns_422_after_five_incorrect_otp_attempts_and_removes_code(): void
    {
        $user = User::factory()->create([
            'email' => 'attempts@example.test',
            'status' => 'active',
        ]);
        Mail::fake();

        $this->postJson('/api/forgot-password', ['email' => $user->email])
            ->assertOk();
        $sentCode = Mail::sent(EmailOtp::class)->first()->code;
        $wrongCode = str_pad((string) (((int) $sentCode + 1) % 1_000_000), 6, '0', STR_PAD_LEFT);

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/api/verify-otp', [
                'email' => $user->email,
                'otp' => $wrongCode,
            ])->assertUnprocessable();
        }

        $this->assertDatabaseMissing('email_otps', ['email' => $user->email]);
    }
}
