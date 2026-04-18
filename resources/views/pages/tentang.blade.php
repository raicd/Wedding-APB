@extends('layouts.app')
@section('title','Tentang Kami - EverAfter')
@section('content')

<section style="padding:5rem 0 3rem;background:linear-gradient(135deg,var(--pink-50),var(--cream-100));">
    <div class="container">
        <div style="display:flex;gap:3rem;align-items:center;flex-wrap:wrap;">
            <div style="flex:1;min-width:280px;">
                <div class="section-subtitle">Kenali Kami Lebih Dekat</div>
                <h1 style="font-family:var(--font-display);font-size:2.8rem;font-weight:300;margin-bottom:1rem;">
                    Tentang <em style="color:var(--pink-500);">EverAfter</em>
                </h1>
                <p style="color:var(--gray-600);line-height:1.9;font-size:.98rem;margin-bottom:1.5rem;">
                    {{ $wo->deskripsi ?? 'EverAfter adalah wedding organizer terpercaya yang telah melayani ratusan pasangan dalam mewujudkan pernikahan impian mereka. Dengan tim profesional yang berpengalaman dan penuh dedikasi, kami siap menghadirkan pengalaman pernikahan yang tak terlupakan.' }}
                </p>
                <div style="display:flex;gap:1.5rem;flex-wrap:wrap;">
                    <div style="text-align:center;">
                        <div style="font-family:var(--font-display);font-size:2.2rem;color:var(--pink-500);font-weight:600;">500+</div>
                        <div style="font-size:.8rem;color:var(--gray-500);text-transform:uppercase;letter-spacing:.06em;">Pasangan Bahagia</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-family:var(--font-display);font-size:2.2rem;color:var(--gold-400);font-weight:600;">8+</div>
                        <div style="font-size:.8rem;color:var(--gray-500);text-transform:uppercase;letter-spacing:.06em;">Tahun Pengalaman</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-family:var(--font-display);font-size:2.2rem;color:var(--pink-500);font-weight:600;">50+</div>
                        <div style="font-size:.8rem;color:var(--gray-500);text-transform:uppercase;letter-spacing:.06em;">Tim Profesional</div>
                    </div>
                </div>
            </div>
            <div style="flex:1;min-width:250px;text-align:center;font-size:8rem;">💐</div>
        </div>
    </div>
</section>

<!-- Kontak -->
<section class="section" style="background:var(--white);">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-subtitle">Hubungi Kami</div>
            <h2 class="section-title">Informasi Kontak</h2>
        </div>
        <div class="grid grid-3" style="max-width:800px;margin:0 auto;">
            <div class="lokasi-card">
                <div class="lokasi-icon">📞</div>
                <h4 style="margin-bottom:.4rem;">Telepon</h4>
                <p style="font-size:.88rem;color:var(--gray-600);">{{ $wo->telepon ?? '+62 812-3456-7890' }}</p>
            </div>
            <div class="lokasi-card">
                <div class="lokasi-icon">📧</div>
                <h4 style="margin-bottom:.4rem;">Email</h4>
                <p style="font-size:.88rem;color:var(--gray-600);">{{ $wo->email ?? 'hello@everafter.id' }}</p>
            </div>
            <div class="lokasi-card">
                <div class="lokasi-icon">📍</div>
                <h4 style="margin-bottom:.4rem;">Alamat</h4>
                <p style="font-size:.88rem;color:var(--gray-600);">{{ $wo->alamat ?? 'Yogyakarta, Indonesia' }}</p>
            </div>
        </div>

        <div style="text-align:center;margin-top:2.5rem;">
            <a href="https://wa.me/{{ $wo->whatsapp ?? '6281234567890' }}" target="_blank"
               class="wa-cta" style="max-width:400px;margin:0 auto;text-decoration:none;">
                <span class="wa-icon">💬</span>
                <div>
                    <div style="font-weight:600;font-size:1.05rem;">Chat via WhatsApp</div>
                    <div style="font-size:.82rem;opacity:.85;">Respon cepat & ramah</div>
                </div>
            </a>
        </div>
    </div>
</section>
@endsection