@extends('layouts.app')
@section('title','Laporan')
@section('content')
<div class="page-heading">
<div>
<div class="eyebrow">RUANG ASPIRASI <span>/</span> LAPORAN</div>
<h1>{{ auth()->user()->role==='admin'?'Semua Laporan':'Laporan Saya' }}<span class="title-dot">.</span>
</h1>
<p>Setiap suara memiliki cerita. Ikuti perkembangannya di sini.</p>
</div>@if(auth()->user()->role==='user')<a class="button primary" href="{{ route('complaints.create') }}">
<x-icon name="plus"/>Buat Laporan</a>@endif</div>
<section class="card full-card">
<x-filters :categories="$categories"/>
<x-complaint-table :complaints="$complaints"/>
</section>
@endsection
