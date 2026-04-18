@extends('layouts.app')
@section('title','Jadwal Ketersediaan - EverAfter')
@section('content')

<section style="padding:4rem 0 2rem;background:linear-gradient(135deg,var(--pink-50),var(--cream-100));">
    <div class="container text-center">
        <div class="section-subtitle">Cek Ketersediaan</div>
        <h1 class="section-title" style="font-size:2.5rem;">Jadwal Pernikahan</h1>
        <p style="color:var(--gray-500);max-width:420px;margin:.8rem auto 0;">
            Cek tanggal yang masih tersedia untuk hari istimewa Anda
        </p>
    </div>
</section>

<section class="section" style="background:var(--white);">
<div class="container">
    <div style="display:flex;gap:2rem;flex-wrap:wrap;align-items:flex-start;">

        <!-- Kalender -->
        <div style="flex:2;min-width:300px;">
            <div class="calendar-wrapper">
                <div class="calendar-header">
                    <div class="calendar-month" id="calMonthYear">Loading...</div>
                    <div class="calendar-nav">
                        <button class="calendar-nav-btn" onclick="changeMonth(-1)">‹</button>
                        <button class="calendar-nav-btn" onclick="changeMonth(1)">›</button>
                    </div>
                </div>
                <div class="calendar-grid">
                    @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $d)
                    <div class="calendar-day-name">{{ $d }}</div>
                    @endforeach
                </div>
                <div class="calendar-grid" id="calGrid"></div>
            </div>
        </div>

        <!-- Legenda & Info -->
        <div style="flex:1;min-width:220px;">
            <div class="card" style="margin-bottom:1rem;">
                <div class="card-body">
                    <h4 style="font-family:var(--font-display);margin-bottom:1rem;">Keterangan</h4>
                    <div style="display:flex;flex-direction:column;gap:.7rem;">
                        <div style="display:flex;align-items:center;gap:.8rem;">
                            <div style="width:32px;height:32px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:600;color:var(--success);">15</div>
                            <span style="font-size:.88rem;color:var(--gray-600);">Tersedia</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:.8rem;">
                            <div style="width:32px;height:32px;border-radius:50%;background:var(--pink-400);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:600;color:white;">20</div>
                            <span style="font-size:.88rem;color:var(--gray-600);">Sudah Dibooking</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:.8rem;">
                            <div style="width:32px;height:32px;border-radius:50%;border:2px solid var(--pink-400);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:600;">hari</div>
                            <span style="font-size:.88rem;color:var(--gray-600);">Hari Ini</span>
                        </div>
                    </div>
                </div>
            </div>

            <div style="background:var(--pink-50);border:1px solid var(--pink-100);border-radius:var(--radius-lg);padding:1.2rem;">
                <div style="font-weight:600;margin-bottom:.6rem;font-size:.9rem;">📌 Cara Pemesanan</div>
                <ol style="font-size:.82rem;color:var(--gray-600);padding-left:1.2rem;line-height:1.9;">
                    <li>Pilih paket yang diinginkan</li>
                    <li>Cek jadwal ketersediaan</li>
                    <li>Hubungi kami via WhatsApp</li>
                    <li>Diskusikan detail acara</li>
                    <li>Konfirmasi & persiapan dimulai</li>
                </ol>
            </div>

            <div style="margin-top:1rem;">
                <a href="https://wa.me/{{ $wo->whatsapp ?? '6281234567890' }}?text=Halo, saya ingin booking tanggal pernikahan"
                   target="_blank" class="btn btn-primary w-full" style="justify-content:center;background:linear-gradient(135deg,#25d366,#128c7e);">
                    💬 Booking via WhatsApp
                </a>
            </div>
        </div>

    </div>
</div>
</section>

@push('scripts')
<script>
const bookedDates = @json($bookedDates ?? []);
let currentDate = new Date();

function renderCalendar() {
    const year = currentDate.getFullYear();
    const month = currentDate.getMonth();
    const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    document.getElementById('calMonthYear').textContent = monthNames[month] + ' ' + year;

    const grid = document.getElementById('calGrid');
    grid.innerHTML = '';

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();
    const prevDays = new Date(year, month, 0).getDate();
    const today = new Date();

    // Prev month days
    for (let i = firstDay - 1; i >= 0; i--) {
        const div = document.createElement('div');
        div.className = 'calendar-day other-month';
        div.innerHTML = `<div class="day-num">${prevDays - i}</div>`;
        grid.appendChild(div);
    }

    // Current month days
    for (let d = 1; d <= daysInMonth; d++) {
        const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const isBooked = bookedDates.includes(dateStr);
        const isToday = today.getFullYear()===year && today.getMonth()===month && today.getDate()===d;

        const div = document.createElement('div');
        div.className = 'calendar-day' + (isBooked ? ' booked' : ' available') + (isToday ? ' today' : '');
        div.innerHTML = `<div class="day-num">${d}</div>`;
        div.title = isBooked ? 'Sudah Dibooking' : 'Tersedia';
        grid.appendChild(div);
    }

    // Fill remaining
    const total = firstDay + daysInMonth;
    const remain = total % 7 === 0 ? 0 : 7 - (total % 7);
    for (let d = 1; d <= remain; d++) {
        const div = document.createElement('div');
        div.className = 'calendar-day other-month';
        div.innerHTML = `<div class="day-num">${d}</div>`;
        grid.appendChild(div);
    }
}

function changeMonth(dir) {
    currentDate.setMonth(currentDate.getMonth() + dir);
    renderCalendar();
}

renderCalendar();
</script>
@endpush
@endsection