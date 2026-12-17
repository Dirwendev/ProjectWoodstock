@extends('layouts.app')
@section('title', 'Data Hasil Tebangan Kayu')
@section('content')
<div style="padding: 8px 12px; margin-bottom: 16px;">
    <h2>Data Hasil Tebangan Kayu</h2>
    <a href="{{ route('kayu.create') }}" class="btn btn-primary">Tambah</a>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
</div>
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
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->jeniskayu }}</td>
            <td>{{ $row->medilin }}</td>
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
@endsection
