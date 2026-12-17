@extends('layouts.app')
@section('title', 'Lupa kata sandi')
@section('kembali', route('login'))
@section('content')
<form class="akun" method="POST" action="{{ route('password.email') }}">
    @csrf
    <h1>Lupa kata sandi</h1>
    @if (session('pesan'))
        <p class="pesan" role="status">{{ session('pesan') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error" role="alert">{{ $error }}</p>
    @endforeach
    <label>Email akun Anda
        <input type="email" name="email" value="{{ old('email') }}" maxlength="191" autocomplete="username" required autofocus>
    </label>
    <button class="btn btn-primary">Kirim tautan</button>
    <p>Sudah ingat? <a href="{{ route('login') }}">Masuk</a></p>
</form>
@endsection
