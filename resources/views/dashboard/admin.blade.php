@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <h1>Dashboard Admin PSB</h1>
@stop

@section('content')

<div class="row">

<div class="col-md-4">

<div class="small-box bg-primary">

<div class="inner">

<h3>{{ $totalSiswa }}</h3>

<p>Calon Siswa</p>

</div>

<div class="icon">

<i class="fas fa-users"></i>

</div>

</div>

</div>

<div class="col-md-4">

<div class="small-box bg-success">

<div class="inner">

<h3>{{ $totalJurusan }}</h3>

<p>Jurusan</p>

</div>

<div class="icon">

<i class="fas fa-school"></i>

</div>

</div>

</div>

<div class="col-md-4">

<div class="small-box bg-warning">

<div class="inner">

<h3>{{ $totalPendaftaran }}</h3>

<p>Pendaftaran</p>

</div>

<div class="icon">

<i class="fas fa-file-alt"></i>

</div>

</div>

</div>

</div>

<div class="card">

<div class="card-header">

<h3 class="card-title">

Grafik Pendaftaran

</h3>

</div>

<div class="card-body">

<canvas id="chart"></canvas>

</div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('chart'),{

type:'bar',

data:{

labels:['Jan','Feb','Mar','Apr','Mei','Jun'],

datasets:[{

label:'Pendaftar',

data:[12,19,5,8,15,25]

}]

}

});

</script>

@stop