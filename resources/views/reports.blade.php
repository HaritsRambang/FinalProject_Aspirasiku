@extends('layouts.app')
@section('title','Rekap Laporan')
@section('content')
<div class="page-heading">
<div>
<div class="eyebrow">ANALITIK <span>/</span> REKAP</div>
<h1>Dari Suara, Jadi Data<span class="title-dot">.</span>
</h1>
<p>Ringkasan penanganan laporan untuk keputusan yang lebih terarah.</p>
</div>
<div class="heading-actions">
<button class="button outline" type="button" onclick="window.print()">
<x-icon name="download"/>Cetak / PDF</button>
<a class="button primary" href="{{ route('admin.export',request()->query()) }}">
<x-icon name="download"/>Ekspor CSV</a>
</div>
</div>
<section class="report-stats">@foreach(\App\Enums\ComplaintStatus::cases() as $s)<div class="card">
<x-badge :status="$s"/>
<strong>{{ $counts->get($s->value,0) }}</strong>
</div>@endforeach</section>
<section class="card full-card">
<x-filters :categories="$categories"/>
<x-complaint-table :complaints="$complaints"/>
</section>
<p class="muted export-note">Ekspor CSV mencakup seluruh hasil filter. Cetak/PDF mengikuti halaman tabel yang sedang ditampilkan.</p>
@endsection
