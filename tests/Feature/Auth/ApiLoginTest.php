<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ApiLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_right_password_gives_a_token_that_works(): void
    {
        $user = User::factory()->create();

        $response = $this->logIn($user, 'password');

        $response->assertOk();
        $response->assertJsonPath('user.id', $user->id);

        // Use the real token, like the phone app does
        $this->withToken($response->json('token'))->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }

    public function test_wrong_password_gives_an_error_and_no_token(): void
    {
        $response = $this->logIn(User::factory()->create(), 'wrong-password');

        $response->assertJsonValidationErrors(['email' => 'Email or password is wrong.']);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_wrong_token_gives_401(): void
    {
        $this->withToken('wrong-token')->getJson('/api/user')->assertUnauthorized();
    }

    public function test_token_stops_working_after_logout(): void
    {
        $user = User::factory()->create();
        $phone = $this->logIn($user, 'password')->json('token');
        $tablet = $this->logIn($user, 'password')->json('token');

        $this->withToken($phone)->postJson('/api/logout')->assertNoContent();

        // Laravel remembers the user inside one test: forget it, so the token is checked again
        $this->app->make('auth')->forgetGuards();
        $this->withToken($phone)->getJson('/api/user')->assertUnauthorized();

        // Only this phone is logged out
        $this->app->make('auth')->forgetGuards();
        $this->withToken($tablet)->getJson('/api/user')->assertOk();
    }

    public function test_sixth_try_in_a_minute_is_blocked(): void
    {
        $user = User::factory()->create();

        for ($try = 1; $try <= 5; $try++) {
            $this->logIn($user, 'wrong-password')->assertUnprocessable();
        }

        // Even with the right password
        $this->logIn($user, 'password')->assertTooManyRequests();
    }

    private function logIn(User $user, string $password): TestResponse
    {
        return $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => $password,
            'device_name' => 'Test phone',
        ]);
    }
}
