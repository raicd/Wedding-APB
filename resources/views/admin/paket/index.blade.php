@extends('layouts.admin')

@section('page-title','Paket')

@section('content')

<button onclick="openForm()" class="btn btn-primary mb-2">+ Tambah</button>

<div id="formBox" style="display:none;" class="card mb-2">
<div class="card-body">
<input id="nama" class="form-control mb-2" placeholder="Nama">
<input id="harga" class="form-control mb-2" placeholder="Harga">
<button onclick="tambah()" class="btn btn-primary">Simpan</button>
</div>
</div>

<ul id="list"></ul>

<script>

function openForm(){
document.getElementById('formBox').style.display='block';
}

function load(){
fetch('/admin/api/paket')
.then(r=>r.json())
.then(d=>{
let h='';
d.forEach(p=>{
h+=`<li>${p.nama} - Rp ${p.harga}
<button onclick="hapus(${p.id})">x</button></li>`;
});
document.getElementById('list').innerHTML=h;
});
}

function tambah(){
fetch('/admin/paket',{
method:'POST',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
body:new URLSearchParams({
nama:document.getElementById('nama').value,
harga:document.getElementById('harga').value
})
}).then(load);
}

function hapus(id){
fetch('/admin/paket/'+id,{
method:'DELETE',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}
}).then(load);
}

load();

</script>

@endsection