<?php

namespace Tests\Feature;

use App\Models\Kayu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Web service untuk aplikasi Android. */
class ApiTest extends TestCase
{
    use RefreshDatabase;

    private const KAYU = ['jeniskayu' => 'Jati', 'diameter_pangkal' => '30', 'diameter_ujung' => '20', 'panjang' => '4'];

    private function masuk(?User $user = null): User
    {
        $user ??= User::factory()->create();
        $token = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertOk()->json('token');
        $this->withToken($token);

        return $user;
    }

    public static function alamatTerkunci(): array
    {
        return [['get', '/api/dashboard'], ['get', '/api/jenis'], ['get', '/api/kayu'], ['get', '/api/kayu/1'],
            ['post', '/api/kayu'], ['put', '/api/kayu/1'], ['delete', '/api/kayu/1'], ['post', '/api/logout']];
    }

    #[DataProvider('alamatTerkunci')]
    public function test_without_token_is_401_json(string $method, string $url): void
    {
        // Tanpa header Accept pun jawabannya JSON, bukan pengalihan ke halaman login.
        $this->$method($url)->assertUnauthorized()->assertHeader('Content-Type', 'application/json');
        $this->withToken('1|palsu')->$method($url)->assertUnauthorized();
    }

    public function test_register_returns_working_token(): void
    {
        $token = $this->postJson('/api/daftar', ['name' => 'Budi', 'email' => ' Budi@Example.com ', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'])
            ->assertCreated()->assertJsonPath('user.email', 'budi@example.com')->assertJsonMissingPath('user.password')->json('token');

        $this->withToken($token)->getJson('/api/jenis')->assertOk()->assertJsonPath('data', config('kayu.jenis'));
    }

    public function test_wrong_password_is_422_then_throttled(): void
    {
        $user = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', ['email' => $user->email, 'password' => 'salah'])
                ->assertUnprocessable()->assertJsonPath('errors.email.0', 'Email atau kata sandi salah.');
        }
        $pesan = $this->postJson('/api/login', ['email' => $user->email, 'password' => 'password'])->assertUnprocessable()->json('errors.email.0');
        $this->assertStringStartsWith('Terlalu banyak percobaan', $pesan);
    }

    public function test_logout_revokes_only_this_token(): void
    {
        $user = User::factory()->create();
        $user->createToken('lain');
        $this->masuk($user);
        $this->postJson('/api/logout')->assertNoContent();

        $this->assertSame(['lain'], $user->tokens()->pluck('name')->all());
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/kayu')->assertUnauthorized();
    }

    public function test_token_expires_after_30_days(): void
    {
        $this->masuk();
        $this->travel(31)->days();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/kayu')->assertUnauthorized();
    }

    public function test_password_reset_revokes_tokens(): void
    {
        $user = User::factory()->create();
        $user->createToken('android');
        $this->post('/reset-sandi', ['token' => Password::createToken($user), 'email' => $user->email, 'password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1'])
            ->assertRedirect('/login');
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_crud_computes_volume_and_returns_numbers(): void
    {
        $this->masuk();
        $id = $this->postJson('/api/kayu', self::KAYU)->assertCreated()->json('data.id');
        $this->getJson("/api/kayu/$id")->assertOk()
            ->assertExactJson(['data' => ['id' => $id, 'jeniskayu' => 'Jati', 'medilin' => 25, 'panjang' => 4, 'volume' => 0.19635]]);

        $this->putJson("/api/kayu/$id", ['jeniskayu' => 'Mahoni', 'panjang' => 8] + self::KAYU)->assertOk()
            ->assertJsonPath('data.jeniskayu', 'Mahoni')->assertJsonPath('data.volume', 0.392699);

        $this->deleteJson("/api/kayu/$id")->assertNoContent();
        $this->assertSame(0, Kayu::count());
        $this->getJson("/api/kayu/$id")->assertNotFound()->assertHeader('Content-Type', 'application/json');
        $this->getJson('/api/kayu/abc')->assertNotFound();
    }

    public function test_invalid_input_is_422(): void
    {
        $this->masuk();
        $this->postJson('/api/kayu', ['jeniskayu' => 'Beringin', 'panjang' => 'abc', 'diameter_ujung' => ['x']] + self::KAYU)
            ->assertUnprocessable()->assertJsonValidationErrors(['jeniskayu' => 'Pilih jenis kayu dari daftar.', 'panjang', 'diameter_ujung']);
        $this->assertSame(0, Kayu::count());
    }

    public function test_list_is_paged_and_filtered(): void
    {
        Kayu::insert(array_fill(0, 30, ['jeniskayu' => 'Jati', 'medilin' => 25, 'panjang' => 4, 'volume' => 0.19635]));
        Kayu::insert(['jeniskayu' => 'Pinus', 'medilin' => 25, 'panjang' => 4, 'volume' => 0.19635]);
        $this->masuk();

        $this->getJson('/api/kayu')->assertOk()->assertJsonCount(25, 'data')
            ->assertJson(['halaman' => 1, 'halamanTerakhir' => 2, 'total' => 31]);
        $this->getJson('/api/kayu?page=2')->assertJsonCount(6, 'data');
        $this->getJson('/api/kayu?jenis=Pinus')->assertJsonCount(1, 'data')->assertJsonPath('data.0.jeniskayu', 'Pinus');
        $this->getJson('/api/kayu?page=999')->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_dashboard_follows_changes(): void
    {
        $this->masuk();
        $this->getJson('/api/dashboard')->assertOk()->assertJson(['perJenis' => [], 'totalBatang' => 0]);
        $this->postJson('/api/kayu', self::KAYU);

        $this->getJson('/api/dashboard')->assertOk()
            ->assertJsonPath('perJenis.0.jeniskayu', 'Jati')->assertJsonPath('perJenis.0.batang', 1)
            ->assertJsonPath('totalBatang', 1)->assertJsonPath('totalVolume', 0.19635);
    }

    public function test_mass_writes_are_429_json(): void
    {
        $this->masuk();
        for ($i = 0; $i < 60; $i++) {
            $this->postJson('/api/kayu', self::KAYU)->assertCreated();
        }
        $this->postJson('/api/kayu', self::KAYU)->assertTooManyRequests()
            ->assertJsonPath('message', 'Terlalu banyak permintaan. Tunggu 1 menit lalu coba lagi.');
    }
}
