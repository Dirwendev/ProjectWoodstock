<?php

namespace Tests\Feature;

use App\Models\Kayu;
use App\Models\User;
use App\Notifications\ResetSandi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/** Sesi, cache, antrean, dan reset kata sandi memakai tabel di database. */
class TabelLaravelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['session.driver' => 'database', 'cache.default' => 'database', 'queue.default' => 'database']);
    }

    private function kayu(): array
    {
        return ['jeniskayu' => 'Jati', 'diameter_pangkal' => 30, 'diameter_ujung' => 20, 'panjang' => 4];
    }

    public function test_login_is_stored_in_sessions(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');

        $this->assertDatabaseHas('sessions', ['user_id' => $user->id]);
    }

    public function test_dashboard_is_cached_and_refreshed_after_every_change(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/dashboard')->assertViewHas('totalBatang', 0);

        $this->post('/kayu', $this->kayu());
        $this->get('/dashboard')->assertViewHas('totalBatang', 1);

        DB::table('tb_kayu')->update(['volume' => 9]); // tanpa event: masih dari cache
        $this->get('/dashboard')->assertViewHas('totalVolume', 0.19635);

        $this->delete('/kayu/'.Kayu::sole()->id_kayu);
        $this->get('/dashboard')->assertViewHas('totalBatang', 0);
    }

    public function test_stale_dashboard_is_refreshed_in_the_background(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/kayu', $this->kayu());
        $this->get('/dashboard');
        DB::table('tb_kayu')->update(['volume' => 9]);

        $this->travel(90)->seconds();
        $this->get('/dashboard')->assertViewHas('totalVolume', 0.19635);
        $this->get('/dashboard')->assertViewHas('totalVolume', 9.0);
        $this->assertSame(0, DB::table('cache_locks')->count());
    }

    public function test_reset_mail_goes_through_the_queue_and_hides_the_token(): void
    {
        $user = User::factory()->create();
        $this->post('/lupa-sandi', ['email' => $user->email])->assertSessionHas('pesan');

        $this->assertDatabaseHas('password_reset_tokens', ['email' => $user->email]);
        $this->assertSame(1, DB::table('jobs')->count());
        $this->assertStringNotContainsString('"token"', stripslashes(DB::table('jobs')->value('payload')));

        $this->artisan('queue:work', ['--once' => true]);
        $this->assertSame(0, DB::table('jobs')->count());
        $this->assertSame(0, DB::table('failed_jobs')->count());
        $this->assertCount(1, Mail::mailer('array')->getSymfonyTransport()->messages());
    }

    public function test_failed_mail_is_kept_in_failed_jobs(): void
    {
        $user = User::factory()->create();
        $this->post('/lupa-sandi', ['email' => $user->email]);
        config(['mail.default' => 'tidak-ada']);

        for ($i = 0; $i < 3; $i++) {
            $this->artisan('queue:work', ['--once' => true]);
            $this->travel(11)->seconds();
        }

        $this->assertSame(1, DB::table('failed_jobs')->count());
    }

    public function test_password_can_be_reset_once_and_other_devices_are_logged_out(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        DB::table('sessions')->insert(['id' => 'perangkat-lain', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);
        $this->post('/lupa-sandi', ['email' => strtoupper($user->email)]);

        $token = '';
        Notification::assertSentTo($user, ResetSandi::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });
        $this->get("/reset-sandi/$token?email=$user->email")->assertOk()->assertSee($token);

        $isi = ['token' => $token, 'email' => $user->email, 'password' => 'sandi-baru-1', 'password_confirmation' => 'sandi-baru-1'];
        $this->post('/reset-sandi', $isi)->assertRedirect('/login');
        $this->assertDatabaseMissing('sessions', ['id' => 'perangkat-lain']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);

        $this->post('/reset-sandi', $isi)->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $user->email, 'password' => 'sandi-baru-1'])->assertRedirect('/dashboard');
    }

    public function test_unknown_email_gets_the_same_answer(): void
    {
        $user = User::factory()->create();
        $ada = $this->post('/lupa-sandi', ['email' => $user->email])->getSession()->get('pesan');
        $tidak = $this->post('/lupa-sandi', ['email' => 'tidak-ada@example.com'])->getSession()->get('pesan');

        $this->assertSame($ada, $tidak);
        $this->assertSame(1, DB::table('jobs')->count());
        $this->get('/reset-sandi/x?email[]=a')->assertOk();
    }

    public function test_very_long_email_does_not_crash_login(): void
    {
        $this->post('/login', ['email' => str_repeat('a', 60).'@'.str_repeat('b', 60).'.'.str_repeat('c', 60).'.'.str_repeat('d', 60).'.com', 'password' => 'x'])
            ->assertSessionHasErrors('email');
    }
}
