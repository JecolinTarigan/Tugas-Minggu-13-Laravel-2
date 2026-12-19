@extends('layout')

@section('title', 'Login')
@section('heading', 'Login')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="field">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn-solid theme-primary">Masuk</button>
        </form>
        <p style="margin-top:1rem">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </div>
</div>
@endsection
