<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- 🔥 WAJIB UNTUK AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin') — EverAfter</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>

<body class="admin-body">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-name">Ever<span>After</span></div>
        <div class="sidebar-brand-sub">Admin Panel</div>
    </div>

    <nav class="sidebar-nav">

        <div class="sidebar-section-title">Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>

        <div class="sidebar-section-title">Manajemen</div>

        <a href="{{ route('admin.paket.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
            💍 Paket
        </a>

        <a href="{{ route('admin.tema.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.tema.*') ? 'active' : '' }}">
            🎨 Tema
        </a>

        <a href="{{ route('admin.lokasi.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.lokasi.*') ? 'active' : '' }}">
            📍 Lokasi
        </a>

        <a href="{{ route('admin.layanan.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">
            ✨ Layanan
        </a>

        <div class="sidebar-section-title">Booking</div>

        <a href="{{ route('admin.booking.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
            📅 Jadwal
        </a>

        <div class="sidebar-section-title">Pengaturan</div>

        <a href="{{ route('admin.profil.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
            🏢 Profil WO
        </a>

    </nav>

    <!-- FOOTER -->
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:.7rem;margin-bottom:.8rem;">
            <div class="topbar-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div>
                <div style="font-size:.85rem;font-weight:600;">
                    {{ auth()->user()->name ?? 'Admin' }}
                </div>
                <div style="font-size:.72rem;color:var(--gray-500);">
                    Administrator
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline w-full">🚪 Keluar</button>
        </form>
    </div>
</aside>

<!-- MAIN -->
<div class="admin-main">

    <!-- TOPBAR -->
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:1rem;">
            <button id="sidebarToggle">☰</button>
            <div class="topbar-title">@yield('page-title','Dashboard')</div>
        </div>

        <div class="topbar-right">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline">
                🌐 Website
            </a>

            <div style="display:flex;align-items:center;gap:.6rem;">
                <div class="topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="admin-content">

        <!-- ALERT -->
        <div id="alertBox"></div>

        @yield('content')

    </div>
</div>

<!-- MODAL DELETE -->
<div class="modal-overlay" id="confirmModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">⚠️ Konfirmasi</div>
            <button onclick="closeModal('confirmModal')">✕</button>
        </div>

        <div class="modal-body">
            Yakin ingin menghapus data?
        </div>

        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeModal('confirmModal')">Batal</button>
            <button class="btn btn-danger" onclick="executeDelete()">Hapus</button>
        </div>
    </div>
</div>

<script>
// ================= CSRF GLOBAL =================
const CSRF = document.querySelector('meta[name="csrf-token"]').content;

// ================= ALERT =================
function showAlert(message, type='success'){
    const box = document.getElementById('alertBox');
    box.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    setTimeout(()=> box.innerHTML='', 3000);
}

// ================= MODAL DELETE =================
let deleteUrl = null;

function confirmDelete(url){
    deleteUrl = url;
    openModal('confirmModal');
}

function executeDelete(){
    fetch(deleteUrl, {
        method:'DELETE',
        headers:{ 'X-CSRF-TOKEN': CSRF }
    })
    .then(()=> {
        closeModal('confirmModal');
        showAlert('Data berhasil dihapus');
        location.reload(); // bisa diganti load() kalau pakai AJAX table
    });
}

// ================= MODAL =================
function openModal(id){
    document.getElementById(id).classList.add('active');
}
function closeModal(id){
    document.getElementById(id).classList.remove('active');
}

// ================= SIDEBAR =================
document.getElementById('sidebarToggle')?.addEventListener('click', ()=>{
    document.getElementById('sidebar').classList.toggle('open');
});

</script>

@stack('scripts')

</body>
</html>