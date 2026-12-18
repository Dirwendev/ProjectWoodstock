<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Aplikasi di belakang proxy hosting, misalnya Vercel. */
class HostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_links_use_https_behind_a_trusted_proxy(): void
    {
        config(['trustedproxy.proxies' => '*']);

        $this->get('/login', ['X-Forwarded-Proto' => 'https'])->assertSee('action="https://', false);
    }

    public function test_visitors_behind_the_proxy_have_separate_limits(): void
    {
        config(['trustedproxy.proxies' => '*']);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/daftar', [], ['X-Forwarded-For' => '203.0.113.1'])->assertUnprocessable();
        }
        $this->postJson('/api/daftar', [], ['X-Forwarded-For' => '203.0.113.1'])->assertTooManyRequests();
        $this->postJson('/api/daftar', [], ['X-Forwarded-For' => '203.0.113.2'])->assertUnprocessable();
    }

    public function test_forged_address_does_not_bypass_limits_without_a_proxy(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/daftar', [], ['X-Forwarded-For' => "203.0.113.$i"])->assertUnprocessable();
        }
        $this->postJson('/api/daftar', [], ['X-Forwarded-For' => '203.0.113.99'])->assertTooManyRequests();
    }
}
