@extends('adminlte::page')

@section('title','Data Jurusan')

@section('content_header')
<h1>Data Jurusan</h1>
@stop

@section('content')

@if(session('success'))

<script>

Swal.fire({

icon:'success',

title:'Berhasil',

text:'{{ session('success') }}',

timer:2000,

showConfirmButton:false

});

</script>

@endif

<div class="card">

<div class="card-header">

<a href="{{ route('jurusan.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah Jurusan
</a>

<form class="float-right" method="GET">
    <input type="text"
           name="keyword"
           class="form-control"
           placeholder="Cari Jurusan">
</form>

</div>

<div class="card-body">

<table class="table table-bordered table-striped">

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Nama Jurusan</th>

<th>Kuota</th>

<th width="180">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($jurusans as $item)

<tr>

<td>{{ $jurusans->firstItem() + $loop->index }}</td>

<td>{{ $item->kode_jurusan }}</td>

<td>{{ $item->nama_jurusan }}</td>

<td>{{ $item->kuota }}</td>

<td>

<a href="{{ route('jurusan.edit',$item) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('jurusan.destroy',$item->id) }}"
method="POST"
class="form-delete d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

Hapus

</button>

</form>
<script>

$('.form-delete').submit(function(e){

e.preventDefault();

let form=this;

Swal.fire({

title:'Yakin ingin menghapus?',

icon:'warning',

showCancelButton:true,

confirmButtonText:'Ya',

cancelButtonText:'Batal'

}).then((result)=>{

if(result.isConfirmed){

form.submit();

}

});

});

</script>
</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center">

Data Tidak Ada

</td>

</tr>

@endforelse

</tbody>

</table>

<br>

{{ $jurusans->links() }}

</div>

</div>

@stop