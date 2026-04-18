@extends('layouts.admin')

@section('page-title','Profil WO')

@section('content')

<form id="form">
<input name="nama" class="form-control mb-2" placeholder="Nama WO">
<textarea name="deskripsi" class="form-control mb-2"></textarea>
<button class="btn btn-primary">Simpan</button>
</form>

<script>
document.getElementById('form').addEventListener('submit',function(e){
e.preventDefault();

fetch('/admin/profil',{
method:'POST',
headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
body:new FormData(this)
})
.then(()=>alert('Tersimpan'));
});
</script>

@endsection