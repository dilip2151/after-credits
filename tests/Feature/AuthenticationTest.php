<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();

        $this->assertSame('sqlite', $connection->getDriverName());
        $this->assertSame(':memory:', $connection->getDatabaseName());
    }

    public function test_user_can_register_with_a_hashed_password(): void
    {
        $password = 'Example-password-123';

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'register@example.com',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect('/watchlist');

        $user = User::where('email', 'register@example.com')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
    }

    public function test_duplicate_email_cannot_be_registered(): void
    {
        User::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $this->post('/register', [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'Example-password-123',
            'password_confirmation' => 'Example-password-123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_password_confirmation_must_match(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'confirmation@example.com',
            'password' => 'Example-password-123',
            'password_confirmation' => 'Different-password-456',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_can_log_in(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('Example-password-123'),
        ]);

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'Example-password-123',
        ])->assertRedirect('/watchlist');

        $this->assertAuthenticatedAs($user);
    }

    public function test_incorrect_password_does_not_log_user_in(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('Example-password-123'),
        ]);

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'Incorrect-password-456',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_user_can_log_out_and_watchlist_is_protected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get('/watchlist')
            ->assertRedirect(route('login'));
    }

    public function test_signed_in_user_is_redirected_from_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/login')
            ->assertRedirect('/watchlist');
    }

    public function test_repeated_login_attempts_are_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/login', [
                'email' => 'missing@example.com',
                'password' => 'Incorrect-password-456',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/login', [
            'email' => 'missing@example.com',
            'password' => 'Incorrect-password-456',
        ])->assertStatus(429);

        $this->assertGuest();
    }
}