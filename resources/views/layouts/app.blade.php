<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="app-shell">

        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <aside class="sidebar" id="sidebar">

            <div class="sidebar-logo">
                <div class="sidebar-logo-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                </div>
                <div>
                    <div class="sidebar-logo-title">Perpustakaan</div>
                    <div class="sidebar-logo-sub">SISTEM INFORMASI</div>
                </div>
            </div>

            <div class="sidebar-user">
                <div class="sidebar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()->role }}</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-nav-label">Menu Utama</div>

                <a href="{{ route('dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    📊 Dashboard
                    @if(request()->routeIs('dashboard'))<span class="sidebar-nav-dot"></span>@endif
                </a>

                <a href="{{ route('buku.index') }}" class="sidebar-nav-item {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                    📚 Katalog Buku
                    @if(request()->routeIs('buku.*'))<span class="sidebar-nav-dot"></span>@endif
                </a>

                <a href="{{ route('categories.index') }}" class="sidebar-nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    🏷️ Kategori
                    @if(request()->routeIs('categories.*'))<span class="sidebar-nav-dot"></span>@endif
                </a>

                <a href="{{ route('peminjaman.index') }}" class="sidebar-nav-item {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    📖 Peminjaman
                    @if(request()->routeIs('peminjaman.*'))<span class="sidebar-nav-dot"></span>@endif
                </a>

                <a href="{{ route('scan.page') }}" class="sidebar-nav-item {{ request()->routeIs('scan.page') ? 'active' : '' }}">
                    📷 Scan QR
                    @if(request()->routeIs('scan.page'))<span class="sidebar-nav-dot"></span>@endif
                </a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('users.index') }}" class="sidebar-nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        👥 Kelola User
                        @if(request()->routeIs('users.*'))<span class="sidebar-nav-dot"></span>@endif
                    </a>
                @endif
            </nav>

            <div class="sidebar-bottom">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-logout">⏻ Keluar</button>
                </form>
            </div>

        </aside>

        <main class="main-content">

            <button class="hamburger-btn" id="hamburgerBtn">☰</button>

            @yield('content')
        </main>

    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const hamburgerBtn = document.getElementById('hamburgerBtn');

        function toggleSidebar() {
            sidebar.classList.toggle('is-open');
            overlay.classList.toggle('is-open');
        }

        hamburgerBtn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    </script>

</body>
</html>