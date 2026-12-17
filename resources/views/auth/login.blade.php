@extends('layouts.app')
@section('title', 'Masuk')
@section('kembali', route('home'))
@section('content')
<form class="akun" method="POST" action="{{ route('login') }}">
    @csrf
    <h1>Masuk</h1>
    @if (session('pesan'))
        <p class="pesan" role="status">{{ session('pesan') }}</p>
    @endif
    @foreach ($errors->all() as $error)
        <p class="error" role="alert">{{ $error }}</p>
    @endforeach
    <label>Email
        <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
    </label>
    <label>Kata sandi
        <input type="password" name="password" autocomplete="current-password" required>
    </label>
    <button class="btn btn-primary">Masuk</button>
    <p><a href="{{ route('password.request') }}">Lupa kata sandi?</a></p>
    <p>Belum punya akun? <a href="{{ route('daftar') }}">Daftar</a></p>
</form>
@endsection
