@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<section class="page-heading">
<div>
<div class="eyebrow">DESA PACET, MOJOKERTO <span>/</span> RINGKASAN</div>
<h1>Dashboard<span class="title-dot">.</span>
</h1>
<p>Pantau aspirasi, tindak lanjuti laporan, wujudkan perubahan.</p>
</div>
<div class="heading-actions">
<form method="get" class="period-form">
<x-icon name="calendar"/>
<select name="period" aria-label="Periode dashboard" data-auto-submit>
<option value="all">Semua periode</option>@foreach(['week'=>'Minggu ini','month'=>'Bulan ini','year'=>'Tahun ini'] as $key=>$label)<option value="{{ $key }}" @selected(request('period')===$key)>{{ $label }}</option>@endforeach</select>
<x-icon name="chevron"/>
</form>@if(auth()->user()->role==='admin')<a class="button primary" href="{{ route('complaints.index',['status'=>'submitted']) }}">
<x-icon name="plus"/>Tinjau Laporan</a>@else<a class="button primary" href="{{ route('complaints.create') }}">
<x-icon name="plus"/>Buat Laporan</a>@endif</div>
</section>
<section class="stats-grid" aria-label="Ringkasan laporan">
@foreach([['Total Laporan',$total,'Semua suara, satu ruang.','all','featured'],['Menunggu Verifikasi',$counts->get('submitted',0),'Siap untuk ditinjau','submitted',''],['Sedang Ditangani',$counts->get('verified',0)+$counts->get('processing',0),'Dalam proses tindak lanjut','active',''],['Laporan Selesai',$counts->get('resolved',0),'Perubahan yang terwujud','resolved','']] as [$label,$value,$caption,$filter,$class])
<article class="stat-card {{ $class }}">
<div class="stat-top">
<span>{{ $label }}</span>
<a href="{{ route('complaints.index',array_filter(['status'=>in_array($filter,['all','active'])?null:$filter,'handling'=>$filter==='active'?1:null,'period'=>request('period')])) }}" class="stat-link" aria-label="Lihat {{ strtolower($label) }}">
<x-icon name="arrow"/>
</a>
</div>
<strong class="stat-number">{{ str_pad($value,2,'0',STR_PAD_LEFT) }}</strong>
<div class="stat-caption">
<span class="tiny-icon">{{ $filter==='resolved'?'✓':'↗' }}</span>{{ $caption }}</div>
</article>
@endforeach</section>
<div class="dashboard-grid">
<section class="card activity-card">
<div class="card-heading">
<h2>Aktivitas Laporan</h2>
<span class="subtle-label">7 hari terakhir</span>
</div>
<div class="activity-summary">
<strong>{{ collect($activity)->sum('total') }} <small>laporan masuk</small>
</strong>
<span class="chart-legend">
<i>
</i> Laporan</span>
</div>
<div class="bar-chart" role="img" aria-label="Laporan tujuh hari terakhir: {{ collect($activity)->map(fn($a)=>$a['label'].' '.$a['total'])->join(', ') }}">@foreach($activity as $bar)<div class="bar-column">
<div class="bar-track">
<div class="chart-bar {{ $bar['today']?'is-today':'' }}" style="height:{{ $bar['total']?max(10,$bar['total']/max(1,collect($activity)->max('total'))*100):3 }}%">
<span>{{ $bar['total'] }}</span>
</div>
</div>
<span class="bar-label {{ $bar['today']?'today-label':'' }}">{{ $bar['label'] }}</span>
</div>@endforeach</div>
<div class="chart-foot">
<span class="online-dot">
</span> Setiap laporan adalah awal perubahan.</div>
</section>
<section class="card focus-card">
<div class="card-heading">
<h2>{{ auth()->user()->role==='admin'?'Perlu Perhatian':'Langkah Berikutnya' }}</h2>
<span class="soft-icon">
<x-icon name="clock"/>
</span>
</div>
<span class="mini-overline">{{ auth()->user()->role==='admin'?'ANTRIAN VERIFIKASI':'ASPIRASI ANDA BERARTI' }}</span>
<h3>{{ auth()->user()->role==='admin'?$counts->get('submitted',0).' laporan menunggu verifikasi.':'Ada kondisi desa yang perlu dilaporkan?' }}</h3>
<p>{{ auth()->user()->role==='admin'?'Tinjau bukti dan lokasi yang disampaikan warga Desa Pacet.':'Sertakan gambar bukti dan titik lokasi agar laporan dapat ditindaklanjuti.' }}</p>
<a class="button primary" href="{{ auth()->user()->role==='admin'?route('complaints.index',['status'=>'submitted']):route('complaints.create') }}">
<x-icon name="{{ auth()->user()->role==='admin'?'report':'plus' }}"/>{{ auth()->user()->role==='admin'?'Mulai Tinjau':'Tulis Aspirasi' }}<span>↗</span>
</a>
</section>
<section class="card category-card">
<div class="card-heading">
<h2>Kategori Laporan</h2>
<a class="icon-button small" href="{{ auth()->user()->role==='admin'?route('admin.categories'):route('complaints.index') }}" aria-label="Lihat kategori">
<x-icon name="arrow"/>
</a>
</div>
<p class="card-description">Laporan warga berdasarkan bidang layanan.</p>
<div class="category-list">@foreach($categories->take(5) as $cat)<a href="{{ route('complaints.index',['category'=>$cat->id,'period'=>request('period')]) }}" class="category-item">
<span class="category-icon color-{{ $loop->index }}">
<x-icon name="{{ match($cat->name) { 'Jalan dan Fasilitas Umum'=>'building', 'Pelayanan Desa'=>'book', 'Teknologi Informasi'=>'wifi', 'Kebersihan'=>'leaf', 'Keamanan'=>'shield', default=>'folder' } }}"/>
</span>
<span class="category-info">
<strong>{{ $cat->name }}</strong>
<span class="mini-progress">
<i style="width:{{ $total?$cat->complaints_count/$total*100:0 }}%">
</i>
</span>
</span>
<span class="category-count">{{ str_pad($cat->complaints_count,2,'0',STR_PAD_LEFT) }}</span>
</a>@endforeach</div>
<a href="{{ route('complaints.index') }}" class="text-link category-link">Jelajahi semua laporan <span>→</span>
</a>
</section>
<section class="card recent-card">
<div class="card-heading">
<div>
<h2>Laporan Terbaru</h2>
<p class="card-description">Dengarkan, tanggapi, dan tindak lanjuti.</p>
</div>
<a href="{{ route('complaints.index') }}" class="button outline compact">Lihat Semua <span>↗</span>
</a>
</div>
<div class="recent-list">@forelse($recent as $c)<a href="{{ route('complaints.show',$c) }}" class="recent-row">
<span class="avatar pastel-{{ $loop->index%4 }}">{{ mb_substr($c->user->name,0,1) }}{{ mb_substr(explode(' ',$c->user->name)[1]??'',0,1) }}</span>
<div class="recent-info">
<strong>{{ $c->title }}</strong>
<small>{{ $c->user->name }}<span>·</span>{{ $c->category->name }}</small>
</div>
<div class="recent-status">
<x-badge :status="$c->status"/>
<small>{{ $c->created_at->format('d M Y') }}</small>
</div>
</a>@empty<div class="empty-state">
<x-icon name="report"/>
<h3>Belum ada laporan</h3>
<p>Laporan baru akan tampil di sini.</p>
</div>@endforelse</div>
</section>
<section class="card resolution-card">
<div class="card-heading">
<h2>Tingkat Penyelesaian</h2>
<x-icon name="chart"/>
</div>
<div class="gauge-wrap">
<svg viewBox="0 0 240 150" class="gauge" role="img" aria-label="Tingkat penyelesaian {{ $rate===null?'belum tersedia':$rate.' persen' }}">
<defs>
<pattern id="hatch" width="5" height="5" patternTransform="rotate(35)" patternUnits="userSpaceOnUse">
<line x1="0" y1="0" x2="0" y2="5" stroke="#a5b8ae" stroke-width="2"/>
</pattern>
</defs>
<path d="M28 123a92 92 0 0 1 184 0" fill="none" stroke="url(#hatch)" stroke-width="30" stroke-linecap="round"/>
<path d="M28 123a92 92 0 0 1 184 0" fill="none" stroke="#164b34" stroke-width="30" stroke-linecap="round" pathLength="100" stroke-dasharray="{{ max(0.01,$handledRate) }} 100"/>
<path d="M28 123a92 92 0 0 1 184 0" fill="none" stroke="#227b55" stroke-width="30" stroke-linecap="round" pathLength="100" stroke-dasharray="{{ max(0.01,$rate??0) }} 100"/>
</svg>
<div class="gauge-value">
<strong>{{ $rate===null?'N/A':$rate.'%' }}</strong>
<span>Laporan terselesaikan</span>
</div>
</div>
<div class="resolution-legend">
<span>
<i class="dot-green">
</i>Selesai</span>
<span>
<i class="dot-dark">
</i>Ditangani</span>
<span>
<i class="dot-striped">
</i>Menunggu</span>
</div>
<p class="resolution-note">Dari laporan aktif, di luar yang ditolak atau dibatalkan.</p>
</section>
<section class="impact-card">
<span class="impact-kicker">
<span class="online-dot">
</span> BERSAMA BERDAMPAK</span>
<h3>Catat kondisinya.<br>Tunjukkan lokasinya.</h3>
<p>Satu laporan Anda bisa membawa<br>perubahan untuk banyak orang.</p>
<a href="{{ route('help') }}">Lihat alur pelaporan <span>↗</span>
</a>
<div class="impact-rings">
</div>
</section>
</div>
<div class="dashboard-bottom">
<span>
<x-icon name="shield"/>Data laporan hanya dapat diakses oleh pihak berwenang.</span>
<span>Data demo sintetis · Pembaruan {{ now()->format('H:i') }} WIB</span>
</div>
@endsection
