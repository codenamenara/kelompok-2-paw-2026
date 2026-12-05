@extends('auth.layout')
@section('title', 'Daftar')

@section('content')
    <h1>Daftar Akun</h1>

    <form method="POST" action="{{ route('register.process') }}">
        @csrf

        <label for="name">Nama</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="no_hp">No. HP (opsional)</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}">
        @error('no_hp') <div class="error">{{ $message }}</div> @enderror

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required>

        <button type="submit">Daftar</button>
    </form>

    <div class="link">Sudah punya akun? <a href="{{ route('login') }}">Login</a></div>
@endsection
