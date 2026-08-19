@extends('layouts.app')
@section('title', 'Katalog Buku')

@section('content')

    <div class="page-header">
        <div>
            <div class="page-title">Katalog Buku</div>
            <p class="page-subtitle">{{ $bukus->total() }} judul tersedia di koleksi perpustakaan</p>
        </div>

        @if (auth()->user()->isAdmin())
            <a href="{{ route('buku.create') }}" class="btn btn-primary">＋ Tambah Buku</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('buku.index') }}" method="GET" class="search-bar">
        <span>🔍</span>
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul, penulis, atau kategori...">
        @if ($search)
            <a href="{{ route('buku.index') }}" style="color: rgba(12,26,58,0.4); font-size: 18px;">×</a>
        @endif
    </form>

    @if ($bukus->count() > 0)

        <div class="book-grid">
            @foreach ($bukus as $buku)
                <div class="book-card">
                    <div class="book-cover" style="background: {{ ['#1a3370','#112255','#2552b8','#0c1a3a','#0ea5e9','#1e3f8a'][$buku->id % 6] }};">
                        {{ Str::limit($buku->judul, 20) }}
                    </div>
                    <div class="book-card-body">
                        <div class="book-title">{{ Str::limit($buku->judul, 22) }}</div>
                        <div class="book-meta">{{ $buku->penulis }} — {{ $buku->tahun_terbit }}</div>

                        <span class="badge-pill {{ $buku->stok > 0 ? 'badge-stok-ada' : 'badge-stok-habis' }}">
                            {{ $buku->stok > 0 ? 'Stok: ' . $buku->stok : 'Stok Habis' }}
                        </span>

                        <div style="margin-top: 12px; display: flex; gap: 6px; flex-wrap: wrap;">
                            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-secondary btn-sm">Detail</a>

                            @if ($buku->stok > 0)
                                <form action="{{ route('peminjaman.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                    <button type="submit" class="btn btn-primary btn-sm">Pinjam</button>
                                </form>
                            @endif

                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 24px;">{{ $bukus->links() }}</div>

    @else

        <div style="text-align: center; padding: 60px 0;">
            <div style="font-size: 48px;">📚</div>
            <div style="font-size: 18px; font-weight: 600; color: var(--navy-800); margin-top: 12px;">Buku tidak ditemukan</div>
            <div style="color: rgba(12,26,58,0.45); margin-top: 4px;">Coba kata kunci lain</div>
        </div>

    @endif

@endsection