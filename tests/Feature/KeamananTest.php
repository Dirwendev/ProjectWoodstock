<?php

namespace Tests\Feature;

use App\Models\Kayu;
use App\Models\User;
use Database\Seeders\KayuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class KeamananTest extends TestCase
{
    use RefreshDatabase;

    private const KAYU = ['jeniskayu' => 'Jati', 'diameter_pangkal' => '30', 'diameter_ujung' => '20', 'panjang' => '4'];

    public static function inputBerbahaya(): array
    {
        return [
            'angka raksasa' => ['panjang', '1000000000'],
            'tak hingga' => ['panjang', '1e309'],
            'negatif' => ['panjang', '-1'],
            'terlalu kecil' => ['diameter_pangkal', '0.001'],
            'diameter raksasa' => ['diameter_ujung', '1000000'],
            'array' => ['panjang', ['1']],
            'skrip' => ['jeniskayu', '<script>alert(1)</script>'],
            'sql' => ['jeniskayu', "Jati'; DROP TABLE tb_kayu; --"],
        ];
    }

    #[DataProvider('inputBerbahaya')]
    public function test_dangerous_input_is_rejected(string $kolom, mixed $nilai): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/kayu', [$kolom => $nilai] + self::KAYU)->assertSessionHasErrors($kolom);
        $this->assertSame(0, Kayu::count());
    }

    public function test_array_input_does_not_break_the_forms(): void
    {
        $this->from('/login')->post('/login', ['email' => ['x'], 'password' => ['x']])->assertRedirect('/login');
        $this->get('/login')->assertOk();

        $this->actingAs(User::factory()->create());
        $this->from('/kayu/create')->post('/kayu', ['jeniskayu' => ['Jati'], 'panjang' => ['1']] + self::KAYU)->assertRedirect('/kayu/create');
        $this->get('/kayu/create')->assertOk();
    }

    public function test_largest_and_smallest_allowed_values_are_saved(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/kayu', ['diameter_pangkal' => '300', 'diameter_ujung' => '300', 'panjang' => '50'] + self::KAYU)->assertSessionHasNoErrors();
        $this->post('/kayu', ['diameter_pangkal' => '1', 'diameter_ujung' => '1', 'panjang' => '0.1'] + self::KAYU)->assertSessionHasNoErrors();

        $this->assertEqualsWithDelta(353.429174, Kayu::max('volume'), 0.000001);
        $this->assertGreaterThan(0, Kayu::min('volume'));
    }

    public function test_fake_ids_are_not_found(): void
    {
        $this->actingAs(User::factory()->create())->post('/kayu', self::KAYU);
        $id = Kayu::sole()->id_kayu;

        foreach (["{$id}abc", "{$id} OR 1=1", '-1', '999999999'] as $palsu) {
            $this->get('/kayu/'.rawurlencode($palsu).'/edit')->assertNotFound();
        }
        $this->get("/kayu/{$id}")->assertStatus(405); // hapus tidak bisa lewat tautan biasa
    }

    public function test_name_is_escaped(): void
    {
        $this->actingAs(User::factory()->create(['name' => '<script>alert(1)</script>']))
            ->get('/dashboard')->assertDontSee('<script>alert(1)', false)->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_mass_registration_is_limited(): void
    {
        for ($i = 0; $i < 8; $i++) {
            $this->post('/daftar', ['name' => 'Bot', 'email' => "bot{$i}@example.com", 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123']);
            $this->app['auth']->logout();
        }
        $this->assertSame(5, User::count());
    }

    public function test_mass_writes_are_limited(): void
    {
        $this->actingAs(User::factory()->create());
        for ($i = 0; $i < 65; $i++) {
            $this->post('/kayu', self::KAYU);
        }
        $this->assertSame(60, Kayu::count());
    }

    public function test_seeder_is_repeatable_and_list_is_paged_and_filtered(): void
    {
        $this->seed(KayuSeeder::class);
        $this->seed(KayuSeeder::class);
        $this->assertSame(500, Kayu::count());

        $this->actingAs(User::factory()->create());
        $this->assertCount(25, $this->get('/kayu')->assertSee('Halaman 1 dari 20')->viewData('kayu'));
        $this->get('/kayu?page=999')->assertRedirect();
        $this->assertSame(['Jati'], $this->get('/kayu?jenis=Jati')->viewData('kayu')->pluck('jeniskayu')->unique()->all());
        $this->get('/kayu?jenis[]=x')->assertOk()->assertSee('500 data');
    }
}
