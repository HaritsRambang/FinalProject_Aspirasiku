# Scoped delivery gate: perubahan Desa Pacet

Lingkup: identitas, landing, bantuan, formulir bukti/koordinat, dan peta detail. Referensi visual pengguna dipertahankan; ini bukan audit penuh seluruh dashboard lama.

- R-02, R-15, R-16 PASS: teks baru memakai bahasa pelaporan desa dan CTA konkret; tidak memakai em dash atau klaim pemasaran.
- R-03 PASS: screenshot formulir desktop 1440 px dan mobile 360 px; browser memeriksa lebar halaman. Kontrol aksi utama dan zoom minimal 44 px.
- R-17, R-18, R-36, R-38 PASS: tidak menambahkan testimoni, statistik warga, foto kejadian, atau koordinat kejadian fiktif. Dataset lama berlabel sintetis; instalasi baru kosong.
- R-23, R-37 PASS: pengguna meminta logo aspirasi dan lingkup Pacet; simbol percakapan dibuat sesuai permintaan. Arah, dial, dan alasan dicatat dalam DESIGN.md.
- R-24, R-26 PASS: navigasi landing menuju login/registrasi dan panduan yang tersedia. Pilih titik tengah mengisi koordinat; zoom mengubah peta; bantuan terbuka; menu mobile dibuka dan ditutup.
- R-25 PASS pada komponen baru: teks peta/form menggunakan #405b49 atau #53645a pada putih/latar terang; tombol utama memakai putih pada hijau tua. Placeholder diperjelas.
- R-27 PASS: peta memiliki status memuat, belum memilih titik, titik terpilih, error tile, serta izin GPS ditolak. Koordinat manual tersedia pada kegagalan peta.
- R-28 PASS: bantuan berupa aturan pelaporan yang diterapkan aplikasi, tanpa klaim pertanyaan pelanggan yang tidak bersumber.
- R-32, R-39 PASS: tombol native, input koordinat berlabel, region peta bernama, fokus terlihat. Alternatif input manual dan pilih titik tengah tersedia untuk pemakaian keyboard. Disabled dipakai selama permintaan lokasi.
- R-33 PASS: perubahan UI ditulis langsung melalui patch sumber; tidak ada script pengganti string untuk membangun UI.
- R-34 N/A: tidak menambahkan theme toggle.
- R-35 PASS: aplikasi dijalankan; rekaman click-through pada pacet-browser-results.json. Login pelapor, pilih tengah, input koordinat, zoom masuk/keluar, GPS ditolak, validasi required, bantuan, menu mobile. Tidak ada exception JavaScript. Server: 26 test/179 assertion lulus di SQLite dan MariaDB.
- R-40 PASS: peta memiliki ruang tetap 340 px/300 px; script Leaflet lokal dimuat defer; tidak ada hero image baru atau angka Web Vitals yang diklaim.
- Purpose gate PASS: alasan warna, tipografi, kartu dan logo dicatat di DESIGN.md. Tidak menambahkan efek glow, ilustrasi, atau animasi dekoratif. Atribusi OpenStreetMap dipertahankan.
- Liveliness PASS: ENERGY 1 / RHYTHM 2 / MOTION 1; fokus formulir pada bukti dan lokasi, identitas percakapan, hijau sebagai penanda aksi, jarak memisahkan bagian laporan.
- Craftsmanship PASS dalam lingkup perubahan: validasi server, pembatasan akses, bukti lama dipertahankan, koordinat tidak dipilih diam-diam. Lokasi perangkat aktual bergantung izin dan sensor; uji browser menggunakan skenario penolakan izin, bukan klaim akurasi GPS lapangan.

Untouched blocks outside this edit: tata letak analitik dan seluruh kontrol admin lama tidak diaudit ulang secara menyeluruh; hasil pengujian regresi backend tetap lulus.
