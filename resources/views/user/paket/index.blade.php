{{-- resources/views/user/paket/index.blade.php --}}
@extends('layouts.app')
@section('title','Paket Pernikahan - EverAfter')
@section('content')

<section style="padding:4rem 0 2rem;background:linear-gradient(135deg,var(--pink-50),var(--cream-100));">
    <div class="container text-center">
        <div class="section-subtitle">Pilih Paket Anda</div>
        <h1 class="section-title" style="font-size:2.5rem;">Paket Pernikahan</h1>
        <p style="color:var(--gray-500);max-width:460px;margin:.8rem auto 0;">
            Temukan paket yang paling sesuai dengan impian dan budget Anda
        </p>
    </div>
</section>

<section class="section-sm" style="background:var(--white);">
    <div class="container">
        <!-- Filter Bar -->
        <div class="filter-bar">
            <span class="filter-label">Filter:</span>
            <form method="GET" action="{{ route('paket.index') }}" style="display:flex;gap:.8rem;flex-wrap:wrap;align-items:center;flex:1;">
                <select name="tema" class="form-control" style="width:auto;padding:.4rem .8rem;">
                    <option value="">Semua Tema</option>
                    @foreach($temaList ?? [] as $t)
                    <option value="{{ $t->id }}" {{ request('tema') == $t->id ? 'selected' : '' }}>{{ $t->nama }}</option>
                    @endforeach
                </select>
                <select name="lokasi" class="form-control" style="width:auto;padding:.4rem .8rem;">
                    <option value="">Semua Lokasi</option>
                    @foreach($lokasiList ?? [] as $l)
                    <option value="{{ $l->id }}" {{ request('lokasi') == $l->id ? 'selected' : '' }}>{{ $l->nama }}</option>
                    @endforeach
                </select>
                <select name="harga" class="form-control" style="width:auto;padding:.4rem .8rem;">
                    <option value="">Semua Harga</option>
                    <option value="low" {{ request('harga')=='low' ? 'selected':'' }}>Di bawah Rp 20 jt</option>
                    <option value="mid" {{ request('harga')=='mid' ? 'selected':'' }}>Rp 20 jt - 40 jt</option>
                    <option value="high" {{ request('harga')=='high' ? 'selected':'' }}>Di atas Rp 40 jt</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">🔍 Cari</button>
                <a href="{{ route('paket.index') }}" class="btn btn-sm btn-outline">Reset</a>
            </form>
        </div>

        <!-- Grid Paket -->
        <div class="grid grid-3">
            @forelse($paket as $p)
            <div class="package-card">
                <div class="package-card-img">
                    @if($p->gambar)
                        <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->nama }}">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--pink-100),var(--cream-200));display:flex;align-items:center;justify-content:center;font-size:3.5rem;">💍</div>
                    @endif
                    @if($p->tema)
                    <div class="package-badge">{{ $p->tema->nama }}</div>
                    @endif
                </div>
                <div class="package-card-body">
                    <h3 style="font-family:var(--font-display);font-size:1.25rem;margin-bottom:.3rem;">{{ $p->nama }}</h3>
                    @if($p->lokasi)
                    <div style="font-size:.8rem;color:var(--gray-500);margin-bottom:.5rem;">📍 {{ $p->lokasi->nama }}</div>
                    @endif
                    <div class="package-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                    <p style="font-size:.85rem;color:var(--gray-500);margin:.6rem 0 1rem;line-height:1.6;">
                        {{ Str::limit($p->deskripsi, 100) }}
                    </p>
                    <div style="display:flex;gap:.6rem;">
                        <a href="{{ route('paket.show', $p->id) }}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">Detail</a>
                        <a href="https://wa.me/{{ $wo->whatsapp ?? '6281234567890' }}?text=Halo, saya tertarik paket {{ urlencode($p->nama) }}"
                           target="_blank" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">📱 Pesan</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state" style="grid-column:1/-1;">
                <div class="empty-state-icon">💍</div>
                <h3>Belum ada paket tersedia</h3>
                <p>Hubungi kami untuk informasi lebih lanjut</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(isset($paket) && method_exists($paket, 'links'))
        <div style="display:flex;justify-content:center;margin-top:2rem;">
            {{ $paket->links() }}
        </div>
        @endif
    </div>
</section>
@endsection