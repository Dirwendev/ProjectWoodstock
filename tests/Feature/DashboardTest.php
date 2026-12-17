<?php

namespace Tests\Feature;

use App\Models\Kayu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_groups_by_wood_type_largest_volume_first(): void
    {
        foreach ([['Jati', 6, 14, 0.1], ['Jati', 4, 10, 0.2], ['Mahoni', 8, 20, 0.7]] as [$jenis, $medilin, $panjang, $volume]) {
            Kayu::create(['jeniskayu' => $jenis, 'medilin' => $medilin, 'panjang' => $panjang, 'volume' => $volume]);
        }

        $response = $this->get('/dashboard')->assertOk()
            ->assertSeeInOrder(['1,0000 m³', 'Mahoni', 'Jati'])
            ->assertSee('70,0%')->assertSee('30,0%')
            // Rata-rata semua batang: (6+4+8)/3 dan (14+10+20)/3.
            ->assertSeeInOrder(['Total / rata-rata', '6,00', '14,67']);

        $jati = $response->viewData('perJenis')->firstWhere('jeniskayu', 'Jati');
        $this->assertEquals(2, $jati->batang);
        $this->assertEqualsWithDelta(0.3, $jati->volume, 0.000001);
        $this->assertEqualsWithDelta(5, $jati->medilin, 0.001);
        $this->assertEqualsWithDelta(12, $jati->panjang, 0.001);
    }

    public function test_empty_dashboard(): void
    {
        $this->get('/dashboard')->assertOk()->assertSee('Belum ada data tebangan');
    }

    public function test_wood_type_must_come_from_the_list(): void
    {
        $input = ['diameter_pangkal' => 30, 'diameter_ujung' => 20, 'panjang' => 4];

        $this->post('/kayu', ['jeniskayu' => 'jatii'] + $input)
            ->assertSessionHasErrors(['jeniskayu' => 'Pilih jenis kayu dari daftar.']);
        $this->assertSame(0, Kayu::count());

        $this->post('/kayu', ['jeniskayu' => 'Sengon'] + $input)->assertSessionHasNoErrors();
        $this->get('/kayu/'.Kayu::sole()->id_kayu.'/edit')
            ->assertOk()->assertSee('<option value="Sengon" selected>Sengon</option>', false);
    }
}
