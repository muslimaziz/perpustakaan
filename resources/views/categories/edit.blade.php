@extends('layouts.app')
@section('title', 'Edit Kategori')

@section('content')
    <div class="page-header">
        <div class="page-title">Edit Kategori</div>
    </div>

    <div class="card" style="max-width: 480px;">
        @if ($errors->any())
            <div class="alert alert-error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label" for="nama_kategori">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" value="{{ old('nama_kategori', $category->nama_kategori) }}">
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 24px;">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">← Kembali</a>
                <button type="submit" class="btn btn-primary">💾 Perbarui</button>
            </div>
        </form>
    </div>
@endsection