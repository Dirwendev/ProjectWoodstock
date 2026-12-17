@extends('layouts.app')
@section('title', 'Ganti kata sandi')
@section('kembali', route('login'))
@section('content')
<form class="akun" method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <h1>Ganti kata sandi</h1>
    @foreach ($errors->all() as $error)
        <p class="error" role="alert">{{ $error }}</p>
    @endforeach
    <label>Email
        <input type="email" name="email" value="{{ old('email', $email) }}" maxlength="191" autocomplete="username" required>
    </label>
    <label>Kata sandi baru (minimal 8 karakter)
        <input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required autofocus>
    </label>
    <label>Ulangi kata sandi baru
        <input type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
    </label>
    <button class="btn btn-primary">Simpan</button>
    <p><a href="{{ route('password.request') }}">Minta tautan baru</a></p>
</form>
@endsection
