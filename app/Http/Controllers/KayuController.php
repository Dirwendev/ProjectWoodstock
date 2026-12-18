<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengolahKayu;
use App\Models\Kayu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KayuController extends Controller
{
    use MengolahKayu;

    public function index(Request $request)
    {
        $jenis = $this->jenisDipilih($request);
        $kayu = $this->daftarKayu($jenis)->withQueryString();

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
}
