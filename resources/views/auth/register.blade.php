@extends('layouts.guest')
@section('title', 'Register')

@section('content')
    <div class="auth-title">📚 Perpustakaan</div>
    <div class="auth-subtitle">Buat akun baru</div>

    <div style="margin-top: 24px;">
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Nama</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" autofocus>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="role">Daftar sebagai</label>
                <select name="role" id="role" class="form-control">
                    <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota</option>
                    <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
        </form>

        <p style="text-align: center; margin-top: 16px; font-size: 14px; color: rgba(12,26,58,0.6);">
            Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--sky-500); font-weight: 600;">Login di sini</a>
        </p>
    </div>
@endsection