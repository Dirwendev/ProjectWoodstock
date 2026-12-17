<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public static function halamanTerkunci(): array
    {
        return [['get', '/dashboard'], ['get', '/kayu'], ['get', '/kayu/create'], ['get', '/kayu/1/edit'],
            ['post', '/kayu'], ['put', '/kayu/1'], ['delete', '/kayu/1']];
    }

    #[DataProvider('halamanTerkunci')]
    public function test_guest_is_sent_to_login(string $method, string $url): void
    {
        $this->$method($url)->assertRedirect('/login');
    }

    public function test_register_logs_in_and_hashes_password(): void
    {
        $this->post('/daftar', ['name' => 'Budi', 'email' => 'Budi@Example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertRedirect('/dashboard');

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('budi@example.com', $user->email);
        $this->assertNotSame('rahasia123', $user->password);
    }

    public function test_register_rejects_bad_input(): void
    {
        User::factory()->create(['email' => 'ada@example.com']);

        $this->post('/daftar', ['name' => 'X', 'email' => 'ada@example.com', 'password' => 'abc', 'password_confirmation' => 'abc'])
            ->assertSessionHasErrors(['email' => 'Email ini sudah terdaftar. Silakan masuk.', 'password' => 'Kata sandi minimal 8 karakter.']);
        $this->assertSame(1, User::count());
        $this->assertGuest();
    }

    public function test_login_returns_to_the_page_first_requested(): void
    {
        $user = User::factory()->create();
        $this->get('/kayu');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/kayu');
        $this->assertAuthenticatedAs($user);
        $this->get('/login')->assertRedirect('/dashboard');
    }

    public function test_wrong_password_is_rejected_then_throttled(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'salah'])
                ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_locks_pages_and_pages_are_never_cached(): void
    {
        $this->actingAs(User::factory()->create());
        $cache = $this->get('/dashboard')->assertOk()->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cache);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
