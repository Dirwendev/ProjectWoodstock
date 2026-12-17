@extends('layouts.app')
@section('title', 'Data Hasil Tebangan Kayu')
@section('content')
<style>
    .alat { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 8px 12px; margin-bottom: 16px; }
    .alat h2 { width: 100%; margin: 8px 0; }
    .alat form { display: flex; gap: 8px; margin-left: auto; }
    .alat select { padding: 5px 8px; font: inherit; font-size: 14px; }
    .info { margin: 0 12px 12px; }
    .gulir { overflow-x: auto; }
    .halaman { display: flex; gap: 16px; justify-content: center; align-items: center; padding: 16px; }
</style>
<div class="alat">
    <h2>Data Hasil Tebangan Kayu</h2>
    <a href="{{ route('kayu.create') }}" class="btn btn-primary">Tambah</a>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
    <form method="GET" action="{{ route('kayu.index') }}">
        <select name="jenis" aria-label="Saring jenis kayu">
            <option value="">Semua jenis kayu</option>
            @foreach (config('kayu.jenis') as $pilihan)
                <option value="{{ $pilihan }}" @selected($jenis === $pilihan)>{{ $pilihan }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary">Tampilkan</button>
    </form>
</div>
@if (session('pesan'))
    <p class="info" role="status"><b>{{ session('pesan') }}</b></p>
@endif
@foreach ($errors->all() as $error)
    <p class="info error" role="alert">{{ $error }}</p>
@endforeach
@if ($kayu->isEmpty())
    <p class="info">Belum ada data kayu{{ $jenis ? ' untuk jenis '.$jenis : '' }}.</p>
@else
<div class="gulir">
<table class="data" border="1">
    <tr>
        <th>No.</th>
        <th>Jenis Kayu</th>
        <th>Diameter rata-rata / medilin (cm)</th>
        <th>Panjang (m)</th>
        <th>Volume (m³)</th>
        <th>Aksi</th>
    </tr>
    @foreach ($kayu as $row)
        <tr>
            <td>{{ $kayu->firstItem() + $loop->index }}</td>
            <td>{{ $row->jeniskayu }}</td>
            <td>{{ number_format((float) $row->medilin, 2, ',', '.') }}</td>
            <td>{{ number_format((float) $row->panjang, 2, ',', '.') }}</td>
            <td>{{ number_format((float) $row->volume, 6, ',', '.') }}</td>
            <td>
                <a href="{{ route('kayu.edit', $row->id_kayu) }}"><button class="btn btn-edit">Edit</button></a>
                <form method="POST" action="{{ route('kayu.destroy', $row->id_kayu) }}" style="display: inline;"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</div>
<div class="halaman">
    @if (! $kayu->onFirstPage())
        <a class="btn btn-primary" href="{{ $kayu->previousPageUrl() }}">Sebelumnya</a>
    @endif
    <span>Halaman {{ $kayu->currentPage() }} dari {{ $kayu->lastPage() }} ({{ number_format($kayu->total(), 0, ',', '.') }} data)</span>
    @if ($kayu->hasMorePages())
        <a class="btn btn-primary" href="{{ $kayu->nextPageUrl() }}">Berikutnya</a>
    @endif
</div>
@endif
@endsection
