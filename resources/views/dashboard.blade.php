@extends('layouts.app')
@section('title', 'Dashboard Tebangan')
@section('content')
@php
    $angka = fn ($n, $desimal = 0) => number_format((float) $n, $desimal, ',', '.');
    $terbesar = (float) $perJenis->max('volume');
@endphp
<style>
    .dashboard { max-width: 1000px; margin: 0 auto; padding: 24px 16px 40px; color: #1f2937; }
    .dashboard * { box-sizing: border-box; }
    .dashboard .atas { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; margin-bottom: 20px; }
    .dashboard h1 { margin: 0; font-size: 1.6rem; color: #1f3727; }
    .dashboard h2 { margin: 0 0 14px; font-size: 1.1rem; }
    .kartu { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px; margin-bottom: 16px; }
    .ringkasan { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 16px; }
    .ringkasan span { display: block; color: #4b5563; font-size: .9rem; }
    .ringkasan b { font-size: 1.7rem; }
    .batang { display: grid; grid-template-columns: minmax(80px, 120px) 1fr; gap: 12px; align-items: center; padding: 7px 4px; border-radius: 6px; }
    .batang:hover { background: #f3f4f6; }
    .batang .jalur { display: flex; align-items: center; gap: 8px; border-left: 1px solid #9ca3af; }
    .batang .isi { height: 20px; min-width: 2px; background: #2d6a45; border-radius: 0 4px 4px 0; }
    .batang .nilai { white-space: nowrap; font-size: .9rem; font-variant-numeric: tabular-nums; }
    .gulir { overflow-x: auto; }
    .gulir .angka { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .gulir tfoot td { font-weight: 700; background: #e3efd9; }
</style>
<div class="dashboard">
    <div class="atas">
        <h1>Dashboard Tebangan</h1>
        <div>
            <a href="{{ route('kayu.index') }}" class="btn btn-primary">Data kayu</a>
            <a href="{{ route('kayu.create') }}" class="btn btn-primary">Tambah</a>
        </div>
    </div>

    @if ($perJenis->isEmpty())
        <div class="kartu">Belum ada data tebangan. Tekan Tambah untuk memasukkan data pertama.</div>
    @else
        <section class="kartu ringkasan">
            <div><span>Total volume</span><b>{{ $angka($totalVolume, 4) }} m³</b></div>
            <div><span>Total batang</span><b>{{ $angka($totalBatang) }}</b></div>
            <div><span>Jenis kayu</span><b>{{ $perJenis->count() }}</b></div>
        </section>

        <section class="kartu">
            <h2>Volume per jenis kayu (m³)</h2>
            @foreach ($perJenis as $j)
                <div class="batang" title="{{ $j->jeniskayu }}: {{ $angka($j->volume, 6) }} m³ dari {{ $angka($j->batang) }} batang">
                    <div>{{ $j->jeniskayu }}</div>
                    <div class="jalur">
                        {{-- Maksimal 75% supaya angkanya selalu muat di kanan batang. --}}
                        <div class="isi" style="width: {{ $terbesar > 0 ? round($j->volume / $terbesar * 75, 2) : 0 }}%"></div>
                        <span class="nilai">{{ $angka($j->volume, 4) }}</span>
                    </div>
                </div>
            @endforeach
        </section>

        <section class="kartu">
            <h2>Rincian per jenis kayu</h2>
            <div class="gulir">
                <table class="data">
                    <thead>
                        <tr>
                            <th>Jenis kayu</th>
                            <th class="angka">Batang</th>
                            <th class="angka">Volume (m³)</th>
                            <th class="angka">Porsi volume</th>
                            <th class="angka">Rata-rata diameter (cm)</th>
                            <th class="angka">Rata-rata panjang (m)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perJenis as $j)
                            <tr>
                                <td>{{ $j->jeniskayu }}</td>
                                <td class="angka">{{ $angka($j->batang) }}</td>
                                <td class="angka">{{ $angka($j->volume, 6) }}</td>
                                <td class="angka">{{ $totalVolume > 0 ? $angka($j->volume / $totalVolume * 100, 1) : 0 }}%</td>
                                <td class="angka">{{ $angka($j->medilin, 2) }}</td>
                                <td class="angka">{{ $angka($j->panjang, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total / rata-rata</td>
                            <td class="angka">{{ $angka($totalBatang) }}</td>
                            <td class="angka">{{ $angka($totalVolume, 6) }}</td>
                            <td class="angka">100%</td>
                            <td class="angka">{{ $angka($rataMedilin, 2) }}</td>
                            <td class="angka">{{ $angka($rataPanjang, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
