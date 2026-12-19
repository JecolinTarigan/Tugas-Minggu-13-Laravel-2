@extends('layout')

@section('title', 'Daftar Akun')
@section('heading', 'Daftar Akun')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="field">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password" class="form-label">Password (min. 8 karakter)</label>
                <input type="password" id="password" name="password" class="form-control" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                @error('password_confirmation') <div class="error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn-solid theme-primary">Daftar</button>
        </form>
        <p style="margin-top:1rem">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
</div>
@endsection
