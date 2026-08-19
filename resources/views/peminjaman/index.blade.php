@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')

    <div class="page-header">
        <div>
            <div class="page-title">Peminjaman</div>
            <p class="page-subtitle">
                @if (auth()->user()->role !== 'anggota')
                    Daftar seluruh peminjaman buku
                @else
                    Daftar peminjaman buku Anda
                @endif
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <div class="card" style="padding: 0; overflow: hidden;">
        <div style="overflow-x: auto;">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Buku</th>
                        @if (auth()->user()->role !== 'anggota')<th>Peminjam</th>@endif
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjamans as $p)
                        <tr>
                            <td style="font-weight: 600;">{{ $p->buku->judul }}</td>
                            @if (auth()->user()->role !== 'anggota')<td>{{ $p->user->name }}</td>@endif
                            <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                            <td style="{{ $p->isTerlambat() ? 'color:#dc2626;font-weight:700;' : '' }}">{{ $p->tanggal_jatuh_tempo->format('d M Y') }}</td>
                            <td>
                                @if ($p->status === 'dikembalikan')
                                    <span class="badge-pill badge-dikembalikan">Dikembalikan</span>
                                @elseif ($p->isTerlambat())
                                    <span class="badge-pill badge-terlambat">Terlambat</span>
                                @else
                                    <span class="badge-pill badge-dipinjam">Dipinjam</span>
                                @endif
                            </td>
                            <td>
                                @if ($p->status === 'dipinjam' && (auth()->user()->isAdmin() || auth()->user()->role === 'petugas'))
                                    <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST" onsubmit="return confirm('Tandai sudah dikembalikan?')">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-primary btn-sm">Kembalikan</button>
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

    <div style="margin-top: 20px;">{{ $peminjamans->links() }}</div>

@endsection