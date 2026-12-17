<?php

namespace Tests\Feature;

use App\Models\Kayu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KayuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    private array $input = [
        'jeniskayu' => 'Jati',
        'diameter_pangkal' => 30,
        'diameter_ujung' => 20,
        'panjang' => 4,
    ];

    public function test_create_computes_medilin_and_volume(): void
    {
        $this->post('/kayu', $this->input)->assertRedirect('/kayu');

        $kayu = Kayu::sole();
        $this->assertEqualsWithDelta(25, $kayu->medilin, 0.001);
        $this->assertEqualsWithDelta(0.196350, $kayu->volume, 0.000001);
        $this->get('/kayu')->assertOk()->assertSee('Jati')->assertSee('0,196350');
    }

    public function test_update_recomputes_volume(): void
    {
        $this->post('/kayu', $this->input);
        $id = Kayu::sole()->id_kayu;

        $this->get("/kayu/$id/edit")->assertOk();
        $this->put("/kayu/$id", ['jeniskayu' => 'Mahoni', 'panjang' => 8] + $this->input)
            ->assertRedirect('/kayu');

        $kayu = Kayu::sole();
        $this->assertSame('Mahoni', $kayu->jeniskayu);
        $this->assertEqualsWithDelta(0.392699, $kayu->volume, 0.000001);
    }

    public function test_delete_removes_row(): void
    {
        $this->post('/kayu', $this->input);

        $this->delete('/kayu/'.Kayu::sole()->id_kayu)->assertRedirect('/kayu');
        $this->assertSame(0, Kayu::count());
    }

    public function test_invalid_numbers_are_rejected(): void
    {
        $this->post('/kayu', ['diameter_pangkal' => 0, 'panjang' => 'abc'] + $this->input)
            ->assertSessionHasErrors(['diameter_pangkal', 'panjang']);
        $this->assertSame(0, Kayu::count());
    }
}
