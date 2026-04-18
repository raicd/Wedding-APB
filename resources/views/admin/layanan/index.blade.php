@extends('layouts.admin')

@section('page-title','Layanan')

@section('content')

<input id="nama" class="form-control mb-2">
<button onclick="tambah()" class="btn btn-primary">Tambah</button>

<ul id="list"></ul>

<script>
function load(){
fetch('/admin/api/layanan').then(r=>r.json()).then(d=>{
let h='';
d.forEach(l=>h+=`<li>${l.nama} <button onclick="hapus(${l.id})">x</button></li>`);
document.getElementById('list').innerHTML=h;
});
}

function tambah(){
fetch('/admin/layanan',{
method:'POST',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
body:new URLSearchParams({nama:document.getElementById('nama').value})
}).then(load);
}

function hapus(id){
fetch('/admin/layanan/'+id,{
method:'DELETE',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}
}).then(load);
}

load();
</script>

@endsection