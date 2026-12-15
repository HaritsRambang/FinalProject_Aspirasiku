<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#14573f">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') · Aspirasiku</title>
<link rel="icon" href="{{ asset('aspirasi.svg') }}" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('css/lib/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/pacet.css') }}">
@stack('map-assets')
<script src="{{ asset('js/app.js') }}" defer>
</script>
</head>
<body>
<div class="app-shell">
<button class="sidebar-backdrop" aria-label="Tutup navigasi" data-menu-close>
</button>
<aside class="sidebar" id="sidebar">
<x-brand/>
<span class="workspace-label">DESA PACET, MOJOKERTO</span>
<div class="nav-group-label">MENU UTAMA</div>
<nav class="main-nav" aria-label="Menu utama">
<a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard')?'active':'' }}">
<x-icon name="grid"/>Dashboard</a>
<a href="{{ route('complaints.index') }}" class="{{ request()->routeIs('complaints.*','admin.complaints.*')?'active':'' }}">
<x-icon name="report"/>{{ auth()->user()->role==='admin'?'Semua Laporan':'Laporan Saya' }}<span class="nav-count">{{ \App\Models\Complaint::when(auth()->user()->role!=='admin',fn($q)=>$q->where('user_id',auth()->id()))->where('status','submitted')->count() }}</span>
</a>
@if(auth()->user()->role==='admin')<a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*')?'active':'' }}">
<x-icon name="folder"/>Kategori</a>
<a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports')?'active':'' }}">
<x-icon name="chart"/>Rekap Laporan</a>@else<a href="{{ route('complaints.create') }}">
<x-icon name="plus"/>Buat Laporan</a>@endif
</nav>
<div class="nav-group-label general-label">LAINNYA</div>
<nav class="main-nav" aria-label="Pengaturan">
<a href="{{ route('profile') }}" class="{{ request()->routeIs('profile')?'active':'' }}">
<x-icon name="settings"/>Pengaturan</a>
<a href="{{ route('help') }}" class="{{ request()->routeIs('help')?'active':'' }}">
<x-icon name="help"/>Pusat Bantuan</a>
<form action="{{ route('logout') }}" method="post">@csrf<button type="submit">
<x-icon name="logout"/>Keluar</button>
</form>
</nav>
<div class="sidebar-note">
<span class="note-icon">
<x-icon name="leaf"/>
</span>
<h3>Suara kecil.<br>Dampak besar.</h3>
<p>Laporkan kondisi lingkungan<br>Desa Pacet dengan bukti.</p>
<a href="{{ route('help') }}">Kenali Aspirasiku <span>↗</span>
</a>
<div class="note-orbit">
</div>
</div>
<div class="sidebar-footer">
<span class="online-dot">
</span> Ruang aspirasi yang aman</div>
</aside>
<div class="main-area">
<header class="topbar">
<button class="icon-button mobile-menu" aria-label="Buka navigasi" aria-expanded="false" data-menu>
<x-icon name="menu"/>
</button>
<form action="{{ route('complaints.index') }}" class="global-search" role="search">
<x-icon name="search"/>
<input name="q" placeholder="Cari laporan atau nomor tiket..." aria-label="Cari laporan" value="{{ request('q') }}">
<kbd>Ctrl K</kbd>
</form>
<div class="topbar-right">
<a class="icon-button" href="{{ route('complaints.index',['status'=>'submitted']) }}" aria-label="Laporan yang menunggu">
<x-icon name="bell"/>
<span class="notification-dot">
</span>
</a>
<span class="top-divider">
</span>
<a href="{{ route('profile') }}" class="user-menu">
<span class="avatar avatar-self">{{ mb_substr(auth()->user()->name,0,1) }}{{ mb_substr(explode(' ',auth()->user()->name)[1]??'',0,1) }}</span>
<span class="user-info">
<strong>{{ auth()->user()->name }}</strong>
<small>{{ auth()->user()->role==='admin'?'Administrator':'Pelapor' }}</small>
</span>
<x-icon name="chevron"/>
</a>
</div>
</header>
<main id="main-content">@if(session('success'))<div class="alert alert-success" role="status">
<x-icon name="check"/>
<span>{{ session('success') }}</span>
<button type="button" aria-label="Tutup pesan" data-dismiss>×</button>
</div>@endif
@if($errors->any())<div class="alert alert-error" role="alert">
<x-icon name="help"/>
<div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
</div>@endif
@yield('content')</main>
<footer class="page-footer">
<span>© {{ date('Y') }} Aspirasiku · Tim Negoro Angin</span>
<span>Dibuat untuk suara yang lebih didengar.</span>
</footer>
</div>
</div>@stack('scripts')</body>
</html>
