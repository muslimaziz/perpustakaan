@extends('layouts.app')
@section('title', $buku->judul)

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="book-title" style="font-size: 24px;">{{ $buku->judul }}</div>
        <p class="book-meta" style="margin-bottom: 20px;">{{ $buku->penulis }} — {{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</p>

        <table style="width: 100%; font-size: 14px; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px 0; color: rgba(12,26,58,0.55);">Kategori</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $buku->category?->nama_kategori ?? 'Belum ada kategori' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: rgba(12,26,58,0.55);">Stok</td>
                <td style="padding: 8px 0; font-weight: 600;">{{ $buku->stok }}</td>
            </tr>
        </table>

        <div style="text-align: center; padding: 20px 0; border-top: 1px solid var(--navy-50);">
            <div style="font-weight: 600; margin-bottom: 10px;">QR Code Buku</div>
            <img src="{{ route('buku.qrcode', $buku->id) }}" alt="QR Code" style="width: 180px;">
            <p style="font-size: 12px; color: rgba(12,26,58,0.5); margin-top: 8px;">Scan untuk pinjam/kembalikan cepat</p>
        </div>

        <a href="{{ route('buku.index') }}" class="btn btn-secondary" style="margin-top: 16px;">← Kembali</a>
    </div>
@endsection