<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ request()->routeIs('register')?'Daftar':'Masuk' }} · Aspirasiku</title>
<link rel="icon" href="{{ asset('aspirasi.svg') }}">
<link rel="stylesheet" href="{{ asset('css/lib/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/pacet.css') }}">
<script src="{{ asset('js/app.js') }}" defer>
</script>
</head>
<body class="auth-body">
<div class="auth-art">
<x-brand/>
<div class="auth-art-content">
<span class="impact-kicker">DESA PACET, MOJOKERTO</span>
<h1>Suara Anda.<br>Awal perubahan<br>
<em>kita bersama.</em>
</h1>
<p>Sampaikan kondisi lingkungan desa.<br>Sertakan gambar dan titik lokasi.<br>Pantau tanggapan pengelola.</p>
<div class="auth-trust">
<x-icon name="shield"/>Privat, terarah, dan dapat ditelusuri.</div>
</div>
<span class="auth-art-footer">TIM NEGORO ANGIN · FINAL PROJECT PBKK</span>
<div class="auth-circles">
</div>
</div>
<main class="auth-main">
<a class="back-home" href="{{ route('home') }}">← Kembali ke beranda</a>
<div class="auth-form-wrap">
<span class="eyebrow">SELAMAT DATANG DI ASPIRASIKU</span>
<h2>{{ request()->routeIs('register')?'Mulai bawa perubahan.':'Senang bertemu Anda.' }}</h2>
<p class="muted">{{ request()->routeIs('register')?'Buat akun dan sampaikan suara Anda.':'Masuk untuk melanjutkan langkah baik Anda.' }}</p>@if($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif<form method="post" action="{{ request()->routeIs('register')?route('register'):route('login') }}">@csrf @if(request()->routeIs('register'))<label>Nama lengkap<input name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name" placeholder="Nama Anda">
</label>@endif<label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
</label>
<label>Kata sandi<div class="password-field">
<input type="password" name="password" required minlength="8" maxlength="255" autocomplete="{{ request()->routeIs('register')?'new-password':'current-password' }}" placeholder="Minimal 8 karakter">
<button type="button" data-password aria-label="Tampilkan kata sandi">Lihat</button>
</div>
</label>@if(request()->routeIs('register'))<label>Konfirmasi kata sandi<input type="password" name="password_confirmation" required minlength="8" maxlength="255" autocomplete="new-password" placeholder="Ulangi kata sandi">
</label>@endif<button class="button primary full-width auth-submit">{{ request()->routeIs('register')?'Buat Akun':'Masuk ke Aspirasiku' }} <span>↗</span>
</button>
</form>
<p class="auth-switch">{{ request()->routeIs('register')?'Sudah punya akun?':'Belum punya akun?' }} <a href="{{ request()->routeIs('register')?route('login'):route('register') }}">{{ request()->routeIs('register')?'Masuk di sini':'Daftar sekarang' }}</a>
</p>@if(app()->environment('local') && !request()->routeIs('register'))<div class="demo-box">
<span>JELAJAHI VERSI DEMO</span>
<div>
<button type="button" data-demo="admin">Sebagai Admin ↗</button>
<button type="button" data-demo="pelapor">Sebagai Pelapor ↗</button>
</div>
<small>Data sintetis · Kata sandi: Aspirasiku123!</small>
</div>@endif</div>
<footer class="auth-footer">© {{ date('Y') }} Aspirasiku. Setiap suara berarti.</footer>
</main>
</body>
</html>
