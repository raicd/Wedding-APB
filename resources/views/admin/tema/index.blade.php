@extends('layouts.admin')

@section('page-title','Tema')

@section('content')

<input id="nama" class="form-control mb-2">
<button onclick="tambah()" class="btn btn-primary">Tambah</button>

<ul id="list"></ul>

<script>
function load(){
fetch('/admin/api/tema').then(r=>r.json()).then(d=>{
let h='';
d.forEach(t=>h+=`<li>${t.nama} <button onclick="hapus(${t.id})">x</button></li>`);
document.getElementById('list').innerHTML=h;
});
}

function tambah(){
fetch('/admin/tema',{
method:'POST',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
body:new URLSearchParams({nama:document.getElementById('nama').value})
}).then(load);
}

function hapus(id){
fetch('/admin/tema/'+id,{
method:'DELETE',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}
}).then(load);
}

load();
</script>

@endsection