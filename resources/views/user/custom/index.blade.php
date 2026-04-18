{{-- resources/views/user/custom/index.blade.php --}}
@extends('layouts.app')
@section('title','Custom Paket - EverAfter')
@section('content')
<section style="padding:4rem 0 2rem;background:linear-gradient(135deg,var(--pink-50),var(--cream-100));">
    <div class="container text-center">
        <div class="section-subtitle">Sesuai Keinginan Anda</div>
        <h1 class="section-title" style="font-size:2.5rem;">Custom Paket</h1>
        <p style="color:var(--gray-500);max-width:480px;margin:.8rem auto 0;">
            Pilih layanan yang Anda butuhkan, lalu hubungi kami untuk mendiskusikan detail dan harga
        </p>
    </div>
</section>
<section class="section" style="background:var(--white);">
<div class="container">
    <div style="max-width:700px;margin:0 auto;">
        <div style="background:var(--pink-50);border:1px solid var(--pink-100);border-radius:var(--radius-lg);padding:1rem 1.5rem;margin-bottom:2rem;display:flex;gap:.8rem;align-items:center;">
            <span style="font-size:1.3rem;">💡</span>
            <p style="font-size:.88rem;color:var(--gray-600);margin:0;">
                <strong>Info:</strong> Harga tidak dihitung otomatis. Setelah memilih layanan, silakan hubungi kami via WhatsApp untuk mendapatkan penawaran terbaik.
            </p>
        </div>

        <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:1.2rem;">Pilih Layanan yang Anda Inginkan:</h3>

        <div id="servicesList" style="display:flex;flex-direction:column;gap:.8rem;margin-bottom:2rem;">
            @forelse($layanan as $l)
            <div>
                <input type="checkbox" class="service-checkbox" id="svc_{{ $l->id }}" name="layanan[]" value="{{ $l->nama }}">
                <label class="service-label" for="svc_{{ $l->id }}">
                    <div class="service-icon-wrap">{{ $l->ikon ?? '✨' }}</div>
                    <div>
                        <div style="font-weight:600;font-size:.92rem;">{{ $l->nama }}</div>
                        <div style="font-size:.8rem;color:var(--gray-500);">{{ $l->deskripsi }}</div>
                    </div>
                </label>
            </div>
            @empty
            @foreach([
                ['id'=>1,'ikon'=>'🍽️','nama'=>'Catering','desc'=>'Menu lezat untuk semua tamu undangan'],
                ['id'=>2,'ikon'=>'🌸','nama'=>'Dekorasi','desc'=>'Dekorasi elegan sesuai tema pilihan Anda'],
                ['id'=>3,'ikon'=>'📸','nama'=>'Dokumentasi Foto','desc'=>'Abadikan setiap momen berharga'],
                ['id'=>4,'ikon'=>'🎥','nama'=>'Videografi','desc'=>'Video sinematik berkualitas tinggi'],
                ['id'=>5,'ikon'=>'💄','nama'=>'Makeup Artist','desc'=>'Tampil cantik memesona di hari spesial'],
                ['id'=>6,'ikon'=>'🎵','nama'=>'Hiburan & Musik','desc'=>'Live music & entertainment pilihan'],
            ] as $l)
            <div>
                <input type="checkbox" class="service-checkbox" id="svc_{{ $l['id'] }}" value="{{ $l['nama'] }}">
                <label class="service-label" for="svc_{{ $l['id'] }}">
                    <div class="service-icon-wrap">{{ $l['ikon'] }}</div>
                    <div>
                        <div style="font-weight:600;font-size:.92rem;">{{ $l['nama'] }}</div>
                        <div style="font-size:.8rem;color:var(--gray-500);">{{ $l['desc'] }}</div>
                    </div>
                </label>
            </div>
            @endforeach
            @endforelse
        </div>

        <!-- Selected Summary -->
        <div id="selectedSummary" style="display:none;background:var(--white);border:1.5px solid var(--pink-200);border-radius:var(--radius-lg);padding:1.2rem;margin-bottom:1.5rem;">
            <div style="font-weight:600;margin-bottom:.6rem;color:var(--pink-500);">✓ Layanan Dipilih:</div>
            <div id="selectedList" style="font-size:.88rem;color:var(--gray-600);"></div>
        </div>

        <div style="display:flex;flex-direction:column;gap:.8rem;">
            <a id="waBtn" href="#" target="_blank"
               class="btn btn-primary" style="justify-content:center;background:linear-gradient(135deg,#25d366,#128c7e);font-size:1rem;padding:.9rem 2rem;">
                💬 Kirim Pilihan via WhatsApp
            </a>
            <p style="text-align:center;font-size:.8rem;color:var(--gray-400);">
                Pilih minimal satu layanan terlebih dahulu
            </p>
        </div>
    </div>
</div>
</section>

@push('scripts')
<script>
const waNumber = '{{ $wo->whatsapp ?? "6281234567890" }}';
const checkboxes = document.querySelectorAll('.service-checkbox');
const summary = document.getElementById('selectedSummary');
const selectedList = document.getElementById('selectedList');
const waBtn = document.getElementById('waBtn');

function updateSummary() {
    const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
    if (selected.length > 0) {
        summary.style.display = 'block';
        selectedList.textContent = selected.join(', ');
        const msg = `Halo EverAfter! Saya ingin custom paket dengan layanan berikut:\n${selected.map(s => '• '+s).join('\n')}\n\nMohon informasi harga dan ketersediaan. Terima kasih!`;
        waBtn.href = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
        waBtn.style.opacity = '1';
        waBtn.style.pointerEvents = 'auto';
    } else {
        summary.style.display = 'none';
        waBtn.href = '#';
        waBtn.style.opacity = '.6';
        waBtn.style.pointerEvents = 'none';
    }
}

checkboxes.forEach(cb => cb.addEventListener('change', updateSummary));
updateSummary();
</script>
@endpush
@endsection