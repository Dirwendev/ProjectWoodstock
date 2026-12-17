<?php

namespace App\Http\Controllers;

use App\Models\Kayu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KayuController extends Controller
{
    public function index()
    {
        return view('kayu.index', ['kayu' => Kayu::orderBy('id_kayu')->get()]);
    }

    public function create()
    {
        return view('kayu.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Kayu::create($this->payload($request));

        return redirect()->route('kayu.index');
    }

    public function edit(Kayu $kayu)
    {
        return view('kayu.edit', ['kayu' => $kayu, 'header' => 'Edit Data Kayu']);
    }

    public function update(Request $request, Kayu $kayu): RedirectResponse
    {
        $kayu->update($this->payload($request));

        return redirect()->route('kayu.index');
    }

    public function destroy(Kayu $kayu): RedirectResponse
    {
        $kayu->delete();

        return redirect()->route('kayu.index');
    }

    /**
     * Validasi input dan hitung medilin (rata-rata diameter, cm)
     * serta volume (m³) = π/4 × d² × panjang, d dalam meter.
     */
    private function payload(Request $request): array
    {
        $data = $request->validate([
            'jeniskayu' => ['required', Rule::in(config('kayu.jenis'))],
            'diameter_pangkal' => ['required', 'numeric', 'gt:0'],
            'diameter_ujung' => ['required', 'numeric', 'gt:0'],
            'panjang' => ['required', 'numeric', 'gt:0'],
        ], [
            'jeniskayu.required' => 'Jenis kayu wajib dipilih.',
            'jeniskayu.in' => 'Pilih jenis kayu dari daftar.',
        ]);

        $medilin = ((float) $data['diameter_pangkal'] + (float) $data['diameter_ujung']) / 2;
        $volume = (pi() / 4) * (($medilin / 100) ** 2) * (float) $data['panjang'];

        return [
            'jeniskayu' => $data['jeniskayu'],
            'medilin' => $medilin,
            'panjang' => $data['panjang'],
            'volume' => $volume,
        ];
    }
}
