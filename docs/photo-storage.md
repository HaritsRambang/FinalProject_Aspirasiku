# Foto laporan dan penyimpanan database

Isi gambar disimpan dalam attachments.file_contents (LONGBLOB pada MySQL/MariaDB). Metadata nama, MIME dan ukuran tetap disimpan. Migrasi menyalin file lama yang tersedia ke database. Salinan file privat tetap dipertahankan untuk kompatibilitas; endpoint mengutamakan isi database, kemudian memakai file lama bila kolom masih kosong.

Foto ditampilkan inline pada detail laporan untuk pemilik dan admin. Tautan foto membuka gambar ukuran penuh pada tab baru; tautan unduh tetap tersedia. Kedua akses memeriksa policy laporan. Tidak ada URL storage publik. Konten biner disembunyikan dari serialisasi model dan tidak diambil oleh relasi daftar lampiran agar render halaman tidak memuat seluruh BLOB ke memori.

Konsekuensi: ukuran database dan backup bertambah sesuai jumlah gambar. Batas tetap tiga gambar, 5 MB per gambar. Backup SQL dengan --hex-blob mencakup gambar yang sudah tersimpan di database.

Validasi: 27 test / 202 assertion lulus pada SQLite. Test khusus penyimpanan, preview, unduhan dan otorisasi juga lulus pada MariaDB (23 assertion). Pengujian menghapus file disk pada storage fake untuk membuktikan endpoint membaca isi database.

## Scoped antislop gate

- R-02/R-15/R-16/R-36/R-38 PASS: teks menyatakan fungsi foto, tanpa klaim kejadian atau aset foto baru.
- R-03/R-40 PASS: gambar memiliki dimensi dan aspect-ratio, object-fit contain, lazy loading; screenshot mobile 360 px dan desktop 1440 px tanpa overflow.
- R-23/R-37/R-31 PASS: fitur diminta pengguna; identitas mengikuti DESIGN.md, ENERGY 1 / RHYTHM 2 / MOTION 1. Frame netral memisahkan bukti dari narasi tanpa memotong foto.
- R-24/R-26/R-35 PASS: browser pelapor dan admin memuat foto inline, membuka ukuran penuh, dan logout; tidak ada exception JavaScript. Bukti: photo-browser-results.json.
- R-25/R-39 PASS: caption #405b49 pada latar terang, alt berisi nama lampiran, link bernama, cursor pointer, hover/active/focus tersedia. Gambar tidak diberi tombol palsu.
- R-27 PASS: indikator memuat, pesan gagal, dan empty state lampiran tersedia.
- R-32/R-33 PASS: tautan native dapat difokuskan dan dibuka dengan keyboard; perubahan langsung pada source, tanpa script penulis ulang UI.
- R-34 N/A: tidak menambah tema.
- Liveliness/craftsmanship PASS dalam lingkup galeri: foto menjadi fokus bukti; caption serta unduhan di bawahnya, ruang gambar stabil, tidak ada dekorasi atau animasi tambahan.
- Untouched blocks: halaman dan kontrol di luar galeri tidak diaudit ulang secara penuh.
