@extends('layouts.admin')

@section('page-title','Dashboard')

@section('content')

<div class="grid grid-3">

<div class="card"><div class="card-body text-center">
<h2 id="paket">0</h2>
<p>Total Paket</p>
</div></div>

<div class="card"><div class="card-body text-center">
<h2 id="booking">0</h2>
<p>Total Booking</p>
</div></div>

<div class="card"><div class="card-body text-center">
<h2 id="layanan">0</h2>
<p>Total Layanan</p>
</div></div>

</div>

<script>
fetch('/admin/api/dashboard')
.then(r=>r.json())
.then(d=>{
document.getElementById('paket').innerText=d.paket;
document.getElementById('booking').innerText=d.booking;
document.getElementById('layanan').innerText=d.layanan;
});
</script>

@endsection