@extends('layouts.app')
@section('title', $header)
@section('kembali', route('kayu.index'))
@section('content')
<form method="POST" action="{{ route('kayu.update', $kayu->id_kayu) }}">
    @csrf
    @method('PUT')
    <table class="data" border="0">
        <tr>
            <th>Edit Data Kayu</th>
            <th></th>
            <th><button type="submit" class="btn btn-primary">Edit</button></th>
        </tr>
        <tr>
            <td>Jenis Kayu</td><td>:</td>
            <td>@include('kayu._jenis', ['terpilih' => old('jeniskayu', $kayu->jeniskayu)])</td>
        </tr>
        <tr>
            <td>Diameter pangkal (cm)</td><td>:</td>
            <td><input type="number" name="diameter_pangkal" value="{{ old('diameter_pangkal', $kayu->medilin) }}" step="0.01" min="1" max="300" required></td>
        </tr>
        <tr>
            <td>Diameter ujung (cm)</td><td>:</td>
            <td><input type="number" name="diameter_ujung" value="{{ old('diameter_ujung', $kayu->medilin) }}" step="0.01" min="1" max="300" required></td>
        </tr>
        <tr>
            <td>Panjang (m)</td><td>:</td>
            <td><input type="number" name="panjang" value="{{ old('panjang', (float) $kayu->panjang) }}" step="0.01" min="0.1" max="50" required></td>
        </tr>
    </table>
    @foreach ($errors->all() as $error)
        <div class="error">{{ $error }}</div>
    @endforeach
</form>
@endsection
