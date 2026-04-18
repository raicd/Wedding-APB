<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EverAfter - Wedding Organizer')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">
        Ever<span>After</span>
    </a>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
        <li><a href="{{ route('paket.index') }}" class="{{ request()->routeIs('paket.*') ? 'active' : '' }}">Paket</a></li>
        <li><a href="{{ route('tema.index') }}" class="{{ request()->routeIs('tema.*') ? 'active' : '' }}">Tema</a></li>
        <li><a href="{{ route('lokasi.index') }}" class="{{ request()->routeIs('lokasi.*') ? 'active' : '' }}">Lokasi</a></li>
        <li><a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">Jadwal</a></li>
        <li><a href="{{ route('custom.index') }}" class="{{ request()->routeIs('custom.*') ? 'active' : '' }}">Custom Paket</a></li>
        <li><a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a></li>
        <li>
            <a href="https://wa.me/{{ $wo->whatsapp ?? '6281234567890' }}" target="_blank" class="nav-cta">
                📱 Hubungi Kami
            </a>
        </li>
    </ul>
    <!-- Mobile toggle -->
    <button class="d-none" id="menuToggle" style="display:none;background:none;border:none;font-size:1.4rem;cursor:pointer;">☰</button>
</nav>

<main>
    @if(session('success'))
        <div class="container" style="padding-top:1rem;">
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        </div>
    @endif
    @yield('content')
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="grid grid-4" style="gap:3rem;">
            <div>
                <div class="footer-brand">Ever<span>After</span></div>
                <p class="footer-desc">{{ $wo->deskripsi_singkat ?? 'Wujudkan pernikahan impian Anda bersama kami. Dengan sentuhan elegan dan penuh cinta.' }}</p>
            </div>
            <div>
                <div class="footer-title">Menu</div>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('paket.index') }}">Paket Pernikahan</a></li>
                    <li><a href="{{ route('tema.index') }}">Tema Pernikahan</a></li>
                    <li><a href="{{ route('lokasi.index') }}">Lokasi Acara</a></li>
                    <li><a href="{{ route('jadwal.index') }}">Jadwal Ketersediaan</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-title">Layanan</div>
                <ul class="footer-links">
                    <li><a href="{{ route('custom.index') }}">Custom Paket</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-title">Hubungi Kami</div>
                <ul class="footer-links">
                    <li>📞 {{ $wo->telepon ?? '+62 812-3456-7890' }}</li>
                    <li>📧 {{ $wo->email ?? 'hello@everafter.id' }}</li>
                    <li>📍 {{ $wo->alamat ?? 'Yogyakarta, Indonesia' }}</li>
                </ul>
                <div style="margin-top:1rem;">
                    <a href="https://wa.me/{{ $wo->whatsapp ?? '6281234567890' }}" target="_blank" class="btn btn-sm" style="background:#25d366;color:#fff;border-radius:999px;">
                        💬 WhatsApp
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} EverAfter. Semua hak dilindungi.</span>
            <span style="color:rgba(255,255,255,.3)">Made with ❤️ in Indonesia</span>
        </div>
    </div>
</footer>

<script>
// Navbar scroll effect
window.addEventListener('scroll', () => {
    document.getElementById('navbar')?.classList.toggle('scrolled', window.scrollY > 20);
});
</script>
@stack('scripts')
</body>
</html>