<?php

namespace App\Http\Controllers;

use App\Models\Kayu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KayuController extends Controller
{
    public function index(Request $request)
    {
        // Jenis yang tidak ada di daftar diabaikan.
        $jenis = in_array($request->query('jenis'), config('kayu.jenis'), true) ? $request->query('jenis') : null;

        $kayu = Kayu::when($jenis, fn ($q) => $q->where('jeniskayu', $jenis))
            ->orderByDesc('id_kayu')
            ->paginate(25)
            ->withQueryString();

        if ($kayu->currentPage() > $kayu->lastPage()) {
            return redirect($kayu->url($kayu->lastPage()));
        }

        return view('kayu.index', ['kayu' => $kayu, 'jenis' => $jenis]);
    }

    public function create()
    {
        return view('kayu.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Kayu::create($this->payload($request));

        return redirect()->route('kayu.index')->with('pesan', 'Data kayu tersimpan.');
    }

    public function edit(Kayu $kayu)
    {
        return view('kayu.edit', ['kayu' => $kayu, 'header' => 'Edit Data Kayu']);
    }

    public function update(Request $request, Kayu $kayu): RedirectResponse
    {
        $kayu->update($this->payload($request));

        return redirect()->route('kayu.index')->with('pesan', 'Perubahan tersimpan.');
    }

    public function destroy(Kayu $kayu): RedirectResponse
    {
        $kayu->delete();

        return redirect()->route('kayu.index')->with('pesan', 'Data kayu dihapus.');
    }

    /**
     * Validasi input dan hitung medilin (rata-rata diameter, cm)
     * serta volume (m³) = π/4 × d² × panjang, d dalam meter.
     */
    private function payload(Request $request): array
    {
        $this->buangArray($request);
        $data = $request->validate([
            'jeniskayu' => ['required', Rule::in(config('kayu.jenis'))],
            'diameter_pangkal' => ['required', 'numeric', 'decimal:0,2', 'between:1,300'],
            'diameter_ujung' => ['required', 'numeric', 'decimal:0,2', 'between:1,300'],
            'panjang' => ['required', 'numeric', 'decimal:0,2', 'between:0.1,50'],
        ], [
            'jeniskayu.required' => 'Jenis kayu wajib dipilih.',
            'jeniskayu.in' => 'Pilih jenis kayu dari daftar.',
            'required' => ':attribute wajib diisi.',
            'numeric' => ':attribute harus berupa angka.',
            'decimal' => ':attribute maksimal 2 angka di belakang koma.',
            'between' => ':attribute harus antara :min dan :max.',
        ], [
            'diameter_pangkal' => 'Diameter pangkal (cm)',
            'diameter_ujung' => 'Diameter ujung (cm)',
            'panjang' => 'Panjang (m)',
        ]);

        // Dibulatkan dulu agar volume cocok dengan angka yang tersimpan.
        $medilin = round(((float) $data['diameter_pangkal'] + (float) $data['diameter_ujung']) / 2, 2);
        $panjang = (float) $data['panjang'];

        return [
            'jeniskayu' => $data['jeniskayu'],
            'medilin' => $medilin,
            'panjang' => $panjang,
            'volume' => Kayu::hitungVolume($medilin, $panjang),
        ];
    }
}
