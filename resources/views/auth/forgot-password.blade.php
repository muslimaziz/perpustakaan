@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
    <div class="auth-title">📚 Perpustakaan</div>
    <div class="auth-subtitle">Lupa password? Kami bantu reset</div>

    <div style="margin-top: 24px;">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if ($errors->any())
            <div class="alert alert-error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif

        <p style="font-size: 13px; color: rgba(12,26,58,0.55); margin-bottom: 16px;">
            Masukkan email akun Anda, kami akan kirim link untuk membuat password baru.
        </p>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" autofocus>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Kirim Link Reset</button>
        </form>

        <p style="text-align: center; margin-top: 16px; font-size: 14px;">
            <a href="{{ route('login') }}" style="color: var(--sky-500);">← Kembali ke Login</a>
        </p>
    </div>
@endsection