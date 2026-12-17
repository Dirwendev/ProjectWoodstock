@extends('layouts.app')
@section('title', 'Tambah Data Kayu')
@section('kembali', route('kayu.index'))
@section('content')
<form method="POST" action="{{ route('kayu.store') }}">
    @csrf
    <table class="data" border="0">
        <tr>
            <th><h2>Tambah Data Kayu</h2></th>
            <th></th>
            <th><button type="submit" class="btn btn-primary">Tambah Data</button></th>
        </tr>
        <tr>
            <td>Jenis Kayu</td><td>:</td>
            <td>@include('kayu._jenis', ['terpilih' => old('jeniskayu')])</td>
        </tr>
        <tr>
            <td>Diameter pangkal (cm)</td><td>:</td>
            <td><input type="number" name="diameter_pangkal" value="{{ old('diameter_pangkal') }}" step="0.01" min="1" max="300" required></td>
        </tr>
        <tr>
            <td>Diameter ujung (cm)</td><td>:</td>
            <td><input type="number" name="diameter_ujung" value="{{ old('diameter_ujung') }}" step="0.01" min="1" max="300" required></td>
        </tr>
        <tr>
            <td>Panjang (m)</td><td>:</td>
            <td><input type="number" name="panjang" value="{{ old('panjang') }}" step="0.01" min="0.1" max="50" required></td>
        </tr>
    </table>
    @foreach ($errors->all() as $error)
        <div class="error">{{ $error }}</div>
    @endforeach
</form>
@endsection
