@extends('layouts.guest')
@section('title', 'Login')

@section('content')

    <div class="auth-title">📚 Perpustakaan</div>
    <div class="auth-subtitle">Silakan login untuk melanjutkan</div>

    <div style="margin-top: 24px;">

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>

            <div class="form-group" style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
                <label><input type="checkbox" name="remember"> Ingat saya</label>
                <a href="{{ route('password.request') }}" style="color: var(--sky-500);">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p style="text-align: center; margin-top: 16px; font-size: 14px; color: rgba(12,26,58,0.6);">
            Belum punya akun? <a href="{{ route('register') }}" style="color: var(--sky-500); font-weight: 600;">Daftar di sini</a>
        </p>

    </div>

@endsection