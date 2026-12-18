<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\MengolahKayu;
use App\Http\Controllers\Controller;
use App\Models\Kayu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class KayuController extends Controller
{
    use MengolahKayu;

    public function jenis(): JsonResponse
    {
        return response()->json(['data' => config('kayu.jenis')]);
    }

    public function dashboard(): JsonResponse
    {
        $rekap = Kayu::rekap();
        // SUM dan AVG dari MySQL berupa teks; di JSON harus berupa angka.
        $rekap['perJenis'] = $rekap['perJenis']->map(fn ($j) => [
            'jeniskayu' => $j->jeniskayu,
            'batang' => (int) $j->batang,
            'volume' => (float) $j->volume,
            'medilin' => (float) $j->medilin,
            'panjang' => (float) $j->panjang,
        ]);

        return response()->json($rekap);
    }

    public function index(Request $request): JsonResponse
    {
        $halaman = $this->daftarKayu($this->jenisDipilih($request));

        return response()->json([
            'data' => array_map($this->baris(...), $halaman->items()),
            'halaman' => $halaman->currentPage(),
            'halamanTerakhir' => $halaman->lastPage(),
            'total' => $halaman->total(),
        ]);
    }

    public function show(Kayu $kayu): JsonResponse
    {
        return response()->json(['data' => $this->baris($kayu)]);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->baris(Kayu::create($this->payload($request)))], 201);
    }

    public function update(Request $request, Kayu $kayu): JsonResponse
    {
        $kayu->update($this->payload($request));

        return response()->json(['data' => $this->baris($kayu)]);
    }

    public function destroy(Kayu $kayu): Response
    {
        $kayu->delete();

        return response()->noContent();
    }

    private function baris(Kayu $kayu): array
    {
        return [
            'id' => $kayu->id_kayu,
            'jeniskayu' => $kayu->jeniskayu,
            'medilin' => (float) $kayu->medilin,
            'panjang' => (float) $kayu->panjang,
            'volume' => (float) $kayu->volume,
        ];
    }
}
