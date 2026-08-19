@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

    <div class="page-header">
        <div>
            <div class="page-title">Dashboard</div>
            <p class="page-subtitle">Selamat datang di sistem perpustakaan.</p>
        </div>
    </div>

    <div class="book-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <div class="card stat-card">
            <div>
                <div class="stat-card-label">Total Buku</div>
                <div class="stat-card-value">{{ $totalBuku }}</div>
            </div>
            <div class="stat-card-icon">📚</div>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-card-label">Total Stok</div>
                <div class="stat-card-value">{{ $totalStok }}</div>
            </div>
            <div class="stat-card-icon">📦</div>
        </div>

        <div class="card stat-card">
            <div>
                <div class="stat-card-label">Total Kategori</div>
                <div class="stat-card-value">{{ $totalKategori }}</div>
            </div>
            <div class="stat-card-icon">🏷️</div>
        </div>
    </div>

@endsection