<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\PendingCommand;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Log in ----------

    public function test_first_page_leads_a_logged_out_visitor_to_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');

        $this->followingRedirects()->get('/')->assertOk()->assertSee('Welcome back');
    }

    public function test_login_page_opens(): void
    {
        $this->get('/login')->assertOk()->assertSee('Welcome back');
    }

    public function test_user_can_log_in_with_the_right_password(): void
    {
        $user = User::factory()->create();

        $response = $this->logIn($user, 'password');

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $response = $this->logIn($user, 'wrong-password');

        $response->assertSessionHasErrors(['email' => 'Email or password is wrong.']);
        $this->assertGuest();
    }

    public function test_unknown_email_gets_the_same_error_as_a_wrong_password(): void
    {
        $response = $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'password']);

        $response->assertSessionHasErrors(['email' => 'Email or password is wrong.']);
        $this->assertGuest();
    }

    public function test_email_and_password_are_required(): void
    {
        $response = $this->post('/login', ['email' => '', 'password' => '']);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    // ---------- Remember me ----------

    public function test_remember_cookie_is_only_set_when_the_box_is_ticked(): void
    {
        $user = User::factory()->create();
        $cookie = Auth::guard('web')->getRecallerName();

        $this->logIn($user, 'password')->assertCookieMissing($cookie);
        $this->post('/logout');

        $this->logIn($user, 'password', ['remember' => '1'])->assertCookie($cookie);
    }

    // ---------- Limit on wrong passwords ----------

    public function test_sixth_try_is_blocked_even_with_the_right_password(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $try) {
            $this->logIn($user, 'wrong-password')
                ->assertSessionHasErrors(['email' => 'Email or password is wrong.']);
        }

        $response = $this->logIn($user, 'password');

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Too many tries', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_user_can_log_in_again_after_waiting_a_minute(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $try) {
            $this->logIn($user, 'wrong-password');
        }

        $this->travel(61)->seconds();
        $this->logIn($user, 'password')->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    // ---------- Dashboard and log out ----------

    public function test_logged_out_user_is_sent_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_logged_in_user_does_not_see_the_login_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect('/dashboard');
    }

    public function test_dashboard_shows_greeting_and_date_in_indian_time(): void
    {
        $user = User::factory()->create(['name' => 'Test User']);
        $this->travelTo('2026-12-16 20:00:00'); // UTC, which is 01:30 on the 17th in India

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()->assertSee('Good morning, Test User')->assertSee('Thursday, 17 December');
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // ---------- Accounts ----------

    public function test_there_is_no_register_page(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_command_creates_a_user_with_a_hashed_password(): void
    {
        $this->createUser('new@example.com', 'long-password-1', 'long-password-1')->assertSuccessful()->run();

        $user = User::where('email', 'new@example.com')->sole();
        $this->assertNotSame('long-password-1', $user->password);
        $this->assertTrue(Hash::check('long-password-1', $user->password));
    }

    public function test_command_refuses_bad_input(): void
    {
        User::factory()->create(['email' => 'used@example.com']);

        $this->createUser('used@example.com', 'long-password-1', 'long-password-1')->assertFailed()->run();
        $this->createUser('not-an-email', 'long-password-1', 'long-password-1')->assertFailed()->run();
        $this->createUser('new@example.com', 'short', 'short')->assertFailed()->run();
        $this->createUser('new@example.com', 'long-password-1', 'long-password-2')->assertFailed()->run();

        $this->assertDatabaseCount('users', 1);
    }

    // ---------- Helpers ----------

    /**
     * @param  array<string, string>  $extra
     */
    private function logIn(User $user, string $password, array $extra = []): TestResponse
    {
        return $this->post('/login', ['email' => $user->email, 'password' => $password, ...$extra]);
    }

    private function createUser(string $email, string $password, string $repeat): PendingCommand
    {
        return $this->artisan('user:create')
            ->expectsQuestion('Name', 'New User')
            ->expectsQuestion('Email', $email)
            ->expectsQuestion('Password (at least 12 characters)', $password)
            ->expectsQuestion('Repeat password', $repeat);
    }
}
