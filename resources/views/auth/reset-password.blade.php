@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
    <div class="auth-title">📚 Perpustakaan</div>
    <div class="auth-subtitle">Buat password baru</div>

    <div style="margin-top: 24px;">
        @if ($errors->any())
            <div class="alert alert-error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $email) }}">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password Baru</label>
                <input type="password" name="password" id="password" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Ubah Password</button>
        </form>
    </div>
@endsection