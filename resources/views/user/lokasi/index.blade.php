{{-- resources/views/user/lokasi/index.blade.php --}}
@extends('layouts.app')
@section('title','Lokasi Acara - EverAfter')
@section('content')
<section style="padding:4rem 0 2rem;background:linear-gradient(135deg,var(--pink-50),var(--cream-100));">
    <div class="container text-center">
        <div class="section-subtitle">Tempat Perayaan</div>
        <h1 class="section-title" style="font-size:2.5rem;">Pilihan Lokasi</h1>
        <p style="color:var(--gray-500);max-width:420px;margin:.8rem auto 0;">Temukan lokasi sempurna untuk momen tak terlupakan Anda</p>
    </div>
</section>
<section class="section" style="background:var(--white);">
<div class="container">
    <div class="grid grid-3">
        @forelse($lokasi as $l)
        <div class="card" style="border-color:var(--pink-100);">
            @if($l->gambar)
            <img src="{{ asset('storage/'.$l->gambar) }}" alt="{{ $l->nama }}" class="card-img">
            @else
            <div style="height:200px;background:linear-gradient(135deg,var(--pink-100),var(--cream-200));display:flex;align-items:center;justify-content:center;font-size:4rem;">{{ $l->ikon ?? '🏛️' }}</div>
            @endif
            <div class="card-body">
                <h3 style="font-family:var(--font-display);font-size:1.2rem;margin-bottom:.5rem;">{{ $l->nama }}</h3>
                <p style="font-size:.85rem;color:var(--gray-500);margin-bottom:.8rem;">{{ $l->deskripsi }}</p>
                @if($l->kapasitas)
                <div class="badge badge-pink">👥 Kapasitas: {{ $l->kapasitas }} orang</div>
                @endif
                @if($l->alamat)
                <div style="margin-top:.6rem;font-size:.8rem;color:var(--gray-500);">📍 {{ $l->alamat }}</div>
                @endif
            </div>
        </div>
        @empty
        @foreach([
            ['Ballroom Grand','🏛️','Ruang elegan dengan pencahayaan kristal premium dan kapasitas besar','500','Jl. Grand Ballroom No. 1'],
            ['Outdoor Garden','🌿','Taman asri terbuka dengan nuansa alam yang romantis dan segar','300','Jl. Taman Indah No. 5'],
            ['Villa Exclusive','🏡','Rumah mewah eksklusif dengan sentuhan hangat dan personal','150','Jl. Villa Sejuk No. 10'],
        ] as [$n,$e,$d,$k,$a])
        <div class="card" style="border-color:var(--pink-100);">
            <div style="height:200px;background:linear-gradient(135deg,var(--pink-100),var(--cream-200));display:flex;align-items:center;justify-content:center;font-size:4rem;">{{ $e }}</div>
            <div class="card-body">
                <h3 style="font-family:var(--font-display);font-size:1.2rem;margin-bottom:.5rem;">{{ $n }}</h3>
                <p style="font-size:.85rem;color:var(--gray-500);margin-bottom:.8rem;">{{ $d }}</p>
                <div class="badge badge-pink">👥 {{ $k }} orang</div>
                <div style="margin-top:.6rem;font-size:.8rem;color:var(--gray-500);">📍 {{ $a }}</div>
            </div>
        </div>
        @endforeach
        @endforelse
    </div>
</div>
</section>
@endsection