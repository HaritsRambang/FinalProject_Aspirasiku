<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Aspirasiku untuk pengaduan dan aspirasi warga Desa Pacet, Mojokerto, dengan gambar bukti dan koordinat lokasi.">
<title>Aspirasiku | Desa Pacet, Mojokerto</title><link rel="icon" href="{{ asset('aspirasi.svg') }}">
<link rel="stylesheet" href="{{ asset('css/lib/bootstrap.min.css') }}"><link rel="stylesheet" href="{{ asset('css/app.css') }}"><link rel="stylesheet" href="{{ asset('css/pacet.css') }}"></head>
<body class="landing-body"><div class="landing-shell">
<header class="landing-nav"><x-brand/><nav aria-label="Navigasi beranda"><a href="#panduan">Panduan laporan</a><a href="{{ route('login') }}" class="button outline">Masuk</a></nav></header>
<main><section class="landing-hero"><div class="hero-copy"><p>Desa Pacet, Kecamatan Pacet, Kabupaten Mojokerto</p><h1>Lihat masalahnya.<br><em>Sampaikan lokasinya.</em></h1><p>Laporkan kondisi jalan, saluran air, kebersihan, atau layanan desa. Sertakan gambar bukti dan titik lokasi agar pengelola dapat memeriksa laporan Anda.</p><div class="hero-actions"><a href="{{ route('register') }}" class="button primary">Daftar untuk melapor</a><a href="{{ route('login') }}" class="text-link">Pantau laporan saya</a></div></div>
<aside class="pacet-brief" id="panduan"><h2>Siapkan sebelum melapor</h2><ul><li>Gambar kondisi yang dilaporkan, dalam format JPG atau PNG.</li><li>Titik koordinat kejadian, dipilih melalui peta OpenStreetMap atau diisi manual.</li><li>Keterangan lokasi, kronologi, dan dampak yang dialami warga.</li></ul><p>Maksimal tiga gambar, masing-masing 5 MB. Laporan dan bukti hanya dapat diakses pemilik laporan serta administrator.</p><p>Setelah dikirim, status dan tanggapan tersedia pada detail laporan. Laporan dapat diedit selama belum diverifikasi.</p></aside></section></main>
<footer class="landing-footer"><x-brand/><span>Proyek pembelajaran FP PBKK untuk konteks Desa Pacet.<br>Belum merupakan layanan resmi Pemerintah Desa Pacet. Data demo diberi label sintetis.</span><a href="{{ route('login') }}">Masuk ke akun</a></footer>
</div></body></html>
