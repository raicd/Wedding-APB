@extends('layouts.app')
@section('title', ($paket->nama ?? 'Detail Paket').' - EverAfter')
@section('content')

<section style="padding:3rem 0;background:var(--cream-50);">
<div class="container">
    <div style="display:flex;gap:2rem;flex-wrap:wrap;">

        <!-- Left: Image -->
        <div style="flex:1;min-width:280px;">
            @if($paket->gambar)
                <img src="{{ asset('storage/'.$paket->gambar) }}" alt="{{ $paket->nama }}"
                     style="width:100%;border-radius:var(--radius-xl);box-shadow:var(--shadow-lg);object-fit:cover;max-height:500px;">
            @else
                <div style="width:100%;height:400px;background:linear-gradient(135deg,var(--pink-100),var(--cream-200));border-radius:var(--radius-xl);display:flex;align-items:center;justify-content:center;font-size:6rem;">💍</div>
            @endif
        </div>

        <!-- Right: Info -->
        <div style="flex:1;min-width:280px;">
            <div style="display:flex;gap:.6rem;margin-bottom:1rem;flex-wrap:wrap;">
                @if($paket->tema)
                <span class="badge badge-pink">🎨 {{ $paket->tema->nama }}</span>
                @endif
                @if($paket->lokasi)
                <span class="badge badge-gold">📍 {{ $paket->lokasi->nama }}</span>
                @endif
            </div>

            <h1 style="font-family:var(--font-display);font-size:2.2rem;margin-bottom:.5rem;">{{ $paket->nama }}</h1>
            <div style="font-family:var(--font-display);font-size:2rem;color:var(--pink-500);font-weight:600;margin-bottom:1.2rem;">
                Rp {{ number_format($paket->harga, 0, ',', '.') }}
            </div>

            <div class="divider"><span>Deskripsi</span></div>
            <p style="color:var(--gray-600);line-height:1.8;margin-bottom:1.5rem;">{{ $paket->deskripsi }}</p>

            @if($paket->layanan && $paket->layanan->count() > 0)
            <div class="divider"><span>Layanan Termasuk</span></div>
            <ul class="package-features" style="margin-bottom:1.5rem;">
                @foreach($paket->layanan as $l)
                <li>{{ $l->ikon ?? '✦' }} {{ $l->nama }}</li>
                @endforeach
            </ul>
            @endif

            <!-- Pesan via WhatsApp -->
            <div style="background:var(--pink-50);border:1px solid var(--pink-100);border-radius:var(--radius-lg);padding:1.2rem;margin-bottom:1.5rem;">
                <div style="font-size:.82rem;color:var(--gray-500);margin-bottom:.6rem;">💡 Semua pemesanan dilakukan melalui WhatsApp</div>
                <a href="https://wa.me/{{ $wo->whatsapp ?? '6281234567890' }}?text=Halo EverAfter, saya tertarik dengan *{{ urlencode($paket->nama) }}* (Rp {{ number_format($paket->harga,0,',','.') }}). Boleh minta informasi lebih lanjut?"
                   target="_blank" class="btn btn-primary w-full" style="justify-content:center;background:linear-gradient(135deg,#25d366,#128c7e);">
                    💬 Pesan Sekarang via WhatsApp
                </a>
            </div>

            <div style="display:flex;gap:.8rem;">
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">📅 Cek Jadwal</a>
                <a href="{{ route('paket.index') }}" class="btn btn-sm" style="flex:1;justify-content:center;background:var(--gray-100);color:var(--gray-700);">← Kembali</a>
            </div>
        </div>
    </div>
</div>
</section>

<!-- Custom Paket Banner -->
<section class="section-sm" style="background:var(--white);">
    <div class="container">
        <div style="background:linear-gradient(135deg,var(--pink-50),var(--cream-100));border:1px solid var(--pink-100);border-radius:var(--radius-xl);padding:2rem;display:flex;align-items:center;justify-content:space-between;gap:1.5rem;flex-wrap:wrap;">
            <div>
                <h3 style="font-family:var(--font-display);font-size:1.4rem;">Ingin paket yang lebih personal?</h3>
                <p style="color:var(--gray-500);font-size:.9rem;margin-top:.3rem;">Buat custom paket sesuai kebutuhan unik Anda</p>
            </div>
            <a href="{{ route('custom.index') }}" class="btn btn-primary">✨ Buat Custom Paket</a>
        </div>
    </div>
</section>
@endsection