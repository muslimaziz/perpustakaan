@extends('layouts.app')
@section('title', 'Edit Buku')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-title">Edit Buku</div>
            <p class="page-subtitle">Perbarui data buku</p>
        </div>
    </div>

    <div class="card" style="max-width: 640px;">
        @if ($errors->any())
            <div class="alert alert-error">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif

        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group">
                <label class="form-label" for="judul">Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $buku->judul) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="penulis">Penulis</label>
                <input type="text" name="penulis" id="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="penerbit">Penerbit</label>
                <input type="text" name="penerbit" id="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="tahun_terbit">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" id="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
            </div>

            <div class="form-group">
                <label class="form-label" for="category_id">Kategori</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $buku->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="stok">Stok</label>
                <input type="number" name="stok" id="stok" class="form-control" value="{{ old('stok', $buku->stok) }}">
            </div>

            <div style="display: flex; justify-content: space-between; margin-top: 24px;">
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">← Kembali</a>
                <button type="submit" class="btn btn-primary">💾 Perbarui Buku</button>
            </div>
        </form>
    </div>
@endsection