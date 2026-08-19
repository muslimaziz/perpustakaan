@extends('layouts.app')
@section('title', 'Aksi Cepat - ' . $buku->judul)

@section('content')
    <div class="card" style="max-width: 500px;">

        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif

        <div style="text-align: center; margin-bottom: 20px;">
            <div style="font-size: 40px;">📷</div>
            <div class="book-title" style="font-size: 20px; margin-top: 8px;">{{ $buku->judul }}</div>
            <div class="book-meta">{{ $buku->penulis }} — {{ $buku->penerbit }}</div>
            <span class="badge-pill {{ $buku->stok > 0 ? 'badge-stok-ada' : 'badge-stok-habis' }}" style="margin-top: 8px;">Stok: {{ $buku->stok }}</span>
        </div>

        <hr style="border: none; border-top: 1px solid var(--navy-50); margin: 20px 0;">

        @if ($peminjamanSaya)
            <div class="alert alert-error" style="background: var(--status-dipinjam-bg); color: var(--status-dipinjam-fg);">
                Anda sedang meminjam buku ini.<br>
                Jatuh tempo: <strong>{{ $peminjamanSaya->tanggal_jatuh_tempo->format('d-m-Y') }}</strong>
            </div>
        @elseif ($buku->stok > 0)
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                <button type="submit" class="btn btn-primary btn-block">📖 Pinjam Buku Ini</button>
            </form>
        @else
            <button class="btn btn-secondary btn-block" disabled>Stok Habis</button>
        @endif

        @if (! is_null($peminjamanAktif))
            <hr style="border: none; border-top: 1px solid var(--navy-50); margin: 20px 0;">
            <div style="font-weight: 600; margin-bottom: 12px;">Sedang Dipinjam Oleh:</div>

            @if ($peminjamanAktif->count() > 0)
                @foreach ($peminjamanAktif as $p)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--navy-50);">
                        <div>
                            <div style="font-weight: 600; font-size: 14px;">{{ $p->user->name }}</div>
                            <div style="font-size: 12px; color: rgba(12,26,58,0.5);">Jatuh tempo: {{ $p->tanggal_jatuh_tempo->format('d-m-Y') }}</div>
                        </div>
                        <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" onsubmit="return confirm('Tandai sudah dikembalikan?')">
                            @csrf @method('PUT')
                            <button type="submit" class="btn btn-primary btn-sm">Kembalikan</button>
                        </form>
                    </div>
                @endforeach
            @else
                <p style="color: rgba(12,26,58,0.5); font-size: 14px;">Tidak ada yang sedang meminjam buku ini.</p>
            @endif
        @endif

        <div style="text-align: center; margin-top: 20px;">
            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-secondary btn-sm">Lihat Detail Buku</a>
        </div>
    </div>
@endsection