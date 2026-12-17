@extends('layouts.app')
@section('title', 'Daftar')
@section('kembali', route('login'))
@section('content')
<form class="akun" method="POST" action="{{ route('daftar') }}">
    @csrf
    <h1>Daftar akun</h1>
    @foreach ($errors->all() as $error)
        <p class="error" role="alert">{{ $error }}</p>
    @endforeach
    <label>Nama
        <input type="text" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus>
    </label>
    <label>Email
        <input type="email" name="email" value="{{ old('email') }}" maxlength="191" autocomplete="username" required>
    </label>
    <label>Kata sandi (minimal 8 karakter)
        <input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </label>
    <label>Ulangi kata sandi
        <input type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
    </label>
    <button class="btn btn-primary">Daftar</button>
    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</form>
@endsection
