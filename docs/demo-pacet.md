# Dataset demo lengkap Desa Pacet

Database aktif: aspirasiku_pbkk_fp_2026. Dataset laporan sebelumnya diganti atas permintaan pengguna. Akun dan kategori dipertahankan.

Hasil: 12 laporan (6 pengaduan, 6 aspirasi), 20 lampiran PNG, 28 riwayat status, dan 6 tanggapan admin. Masing-masing jenis memiliki satu contoh Diajukan, Terverifikasi, Diproses, Selesai, Ditolak, dan Dibatalkan. Seluruh laporan dimiliki akun pelapor@aspirasiku.test agar dapat ditinjau dari satu akun demo.

Setiap laporan berisi kategori, judul, deskripsi, tanggal, keterangan lokasi, koordinat, serta 1 sampai 3 gambar. File PNG dibuat sebagai skema uji berlabel SIMULASI, bukan foto lapangan. Koordinat adalah titik uji sekitar pusat peta Pacet, bukan bukti adanya kejadian nyata. Semua file diperiksa keberadaan, format gambar dan ukurannya setelah penyimpanan.

Perubahan status dibuat melalui ComplaintService sehingga jalur transisi sama dengan aplikasi. Tanggapan mencakup verifikasi, rencana penanganan, progres, keputusan penolakan, dan hasil akhir. Dataset menyediakan demonstrasi seluruh status, bukan klaim bahwa pemerintah desa telah melaksanakan kegiatan tersebut.

Untuk membuat ulang dataset pada database lokal yang sama:

```powershell
php artisan db:seed --class=PacetDemoReportsSeeder --force
```

Perintah ini MENGHAPUS seluruh laporan, lampiran, tanggapan dan riwayat sebelumnya di database demo tersebut. Penghapusan dan pengisian database dilakukan dalam transaksi. File baru dibersihkan saat rollback; file lama yang tidak dirujuk dibersihkan setelah commit. Jangan menjalankannya jika ingin mempertahankan laporan yang sudah dibuat.

database/database.sql telah diperbarui. Untuk memindahkan dataset berikut gambar, sertakan storage/app/private/evidence secara privat, atau jalankan seeder demo setelah instalasi lokal. SQL saja tidak memuat isi file gambar.
