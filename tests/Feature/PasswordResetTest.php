<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
        $response->assertSee('Lupa');
        $response->assertSee('Kata Sandi');
        $response->assertSee(route('password.email'));
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'ilmuwan@example.com',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        Notification::assertSentTo(
            $user,
            ResetPasswordNotification::class,
            function (ResetPasswordNotification $notification) use ($user) {
                return ! empty($notification->token);
            }
        );
    }

    public function test_reset_password_link_not_sent_for_invalid_email(): void
    {
        Notification::fake();

        $response = $this->post(route('password.email'), [
            'email' => 'tidakada@example.com',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
        Notification::assertNothingSent();
    }

    public function test_reset_password_request_validates_email(): void
    {
        $response = $this->post(route('password.email'), [
            'email' => 'bukan-email',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        $response = $this->get(route('password.reset', [
            'token' => 'sample-test-token',
            'email' => 'ilmuwan@example.com',
        ]));

        $response->assertOk();
        $response->assertSee('sample-test-token');
        $response->assertSee('ilmuwan@example.com');
        $response->assertSee(route('password.update'));
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ilmuwan@example.com',
            'password' => Hash::make('password-lama'),
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    public function test_password_cannot_be_reset_with_invalid_token(): void
    {
        $user = User::factory()->create([
            'email' => 'ilmuwan@example.com',
            'password' => Hash::make('password-lama'),
        ]);

        $response = $this->post(route('password.update'), [
            'token' => 'token-palsu-tidak-valid',
            'email' => $user->email,
            'password' => 'password-baru-123',
            'password_confirmation' => 'password-baru-123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('password-lama', $user->fresh()->password));
    }

    public function test_password_reset_requires_matching_confirmation(): void
    {
        $user = User::factory()->create([
            'email' => 'ilmuwan@example.com',
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password-baru-123',
            'password_confirmation' => 'berbeda-123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('password');
    }

    public function test_password_reset_requires_minimum_length(): void
    {
        $user = User::factory()->create([
            'email' => 'ilmuwan@example.com',
        ]);

        $token = Password::broker()->createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors('password');
    }

    public function test_authenticated_users_cannot_access_forgot_or_reset_password_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('password.request'))
            ->assertRedirect(route('home'));

        $this->actingAs($user)
            ->get(route('password.reset', ['token' => 'token-test']))
            ->assertRedirect(route('home'));
    }

    public function test_login_page_contains_link_to_forgot_password(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee(route('password.request'));
    }
}
