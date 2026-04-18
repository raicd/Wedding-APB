{{-- TEMA INDEX --}}
{{-- resources/views/user/tema/index.blade.php --}}
@extends('layouts.app')
@section('title','Tema Pernikahan - EverAfter')
@section('content')
<section style="padding:4rem 0 2rem;background:linear-gradient(135deg,var(--pink-50),var(--cream-100));">
    <div class="container text-center">
        <div class="section-subtitle">Gaya & Estetika</div>
        <h1 class="section-title" style="font-size:2.5rem;">Tema Pernikahan</h1>
        <p style="color:var(--gray-500);max-width:420px;margin:.8rem auto 0;">Pilih tema yang paling mencerminkan kepribadian dan impian Anda</p>
    </div>
</section>
<section class="section" style="background:var(--white);">
<div class="container">
    <div class="grid grid-3" style="gap:1.2rem;">
        @forelse($tema as $t)
        <a href="{{ route('tema.show', $t->id) }}" class="tema-card" style="text-decoration:none;height:360px;">
            @if($t->gambar)
                <img src="{{ asset('storage/'.$t->gambar) }}" alt="{{ $t->nama }}">
            @else
                <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--pink-200),var(--cream-300));display:flex;align-items:center;justify-content:center;font-size:5rem;">🌸</div>
            @endif
            <div class="tema-overlay">
                <div class="tema-name">{{ $t->nama }}</div>
                <div class="tema-desc">{{ $t->deskripsi_singkat }}</div>
                <div style="margin-top:.8rem;font-size:.78rem;opacity:.7;">Lihat Detail →</div>
            </div>
        </a>
        @empty
        @foreach([['Rustic Garden','🌿'],['Modern Elegant','✨'],['Royal Classic','👑'],['Beach Romance','🌊'],['Bohemian Chic','🌺'],['Traditional Jawa','🏵️']] as [$name,$emoji])
        <div class="tema-card" style="height:360px;">
            <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--pink-100),var(--cream-200));display:flex;align-items:center;justify-content:center;font-size:5rem;">{{ $emoji }}</div>
            <div class="tema-overlay">
                <div class="tema-name">{{ $name }}</div>
                <div class="tema-desc">Tema indah untuk hari istimewa</div>
            </div>
        </div>
        @endforeach
        @endforelse
    </div>
</div>
</section>
@endsection