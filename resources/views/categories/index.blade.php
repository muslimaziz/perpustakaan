@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
    <div class="page-header">
        <div>
            <div class="page-title">Kategori</div>
            <p class="page-subtitle">Kelola kategori buku perpustakaan</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="btn btn-primary">＋ Tambah Kategori</a>
        @endif
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Jumlah Buku</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td style="font-weight: 600;">{{ $category->nama_kategori }}</td>
                            <td><span class="badge-pill badge-dipinjam">{{ $category->bukus_count }}</span></td>
                            <td>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div style="margin-top: 20px;">{{ $categories->links() }}</div>
@endsection