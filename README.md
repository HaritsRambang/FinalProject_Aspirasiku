# Aspirasiku

**Aplikasi pengaduan dan aspirasi warga Desa Pacet, Kecamatan Pacet, Kabupaten Mojokerto.**

Aspirasiku membantu warga menyampaikan laporan dengan bukti foto dan titik lokasi, kemudian memantau verifikasi, rencana tindak lanjut, perubahan status, dan tanggapan pengelola.

> **Status:** proyek pembelajaran Final Project PBKK. Aspirasiku **bukan** layanan resmi Pemerintah Desa Pacet. Data contoh dan gambar demonstrasi tidak membuktikan kejadian nyata.

**Tim Negoro Angin**

- Leyan Harits
- Haenu Narendra

## Gambaran aplikasi

![Ikon percakapan pada logo Aspirasiku, sesuai dengan header aplikasi](public/aspirasi.svg)

![Form laporan Aspirasiku dengan peta lokasi Desa Pacet](docs/screenshots/pacet-form-desktop.png)

Dashboard admin versi terbaru:

![Dashboard admin Aspirasiku untuk Desa Pacet](docs/screenshots/02-dashboard-admin.png)

Form laporan pada layar kecil:

![Form laporan Aspirasiku pada perangkat mobile](docs/screenshots/pacet-form-mobile.png)

## Fitur

### Pelapor

- Registrasi, masuk/keluar, melihat/menyembunyikan kata sandi, serta mengubah nama dan email profil.
- Mengirim pengaduan atau aspirasi dengan kategori, judul, uraian, lokasi, dan tanggal kejadian opsional.
- Menentukan koordinat melalui peta OpenStreetMap, memindahkan penanda, memilih titik tengah peta, memakai lokasi perangkat, atau mengisi latitude/longitude secara manual.
- Mengunggah **1–3 gambar JPG/PNG** per laporan, maksimal **5 MB per gambar**. PDF tidak diterima sebagai bukti laporan baru.
- Melihat detail, preview/unduh bukti, koordinat pada peta, timeline status, rencana tindak lanjut, dan tanggapan admin untuk laporannya sendiri.
- Mencari laporan berdasarkan judul/nomor tiket, memfilter status, kategori, rentang tanggal, serta melihat hasil dengan pagination.
- Mengedit atau membatalkan laporan selama statusnya **Diajukan**. Saat edit, bukti yang tersimpan dipertahankan dan gambar tambahan tetap dibatasi tiga file total.
- Menggunakan navigasi mobile, label status yang tetap terbaca tanpa mengandalkan warna, validasi per kolom, dan shortcut `Ctrl+K` untuk menuju pencarian.

### Administrator

- Dashboard berisi total laporan, antrian verifikasi, jumlah ditangani/selesai, grafik aktivitas tujuh hari, ringkasan kategori, laporan terbaru, dan tingkat penyelesaian.
- Filter periode dashboard: minggu ini, bulan ini, tahun ini, atau semua periode.
- Mencari serta memfilter laporan berdasarkan judul/nomor tiket, status, kategori, rentang tanggal, dan status penanganan; daftar menggunakan pagination.
- Mengelola kategori. Kategori yang sudah dipakai tidak dapat dihapus; kategori tersebut dapat dinonaktifkan.
- Memverifikasi, menolak, dan mengubah status laporan sesuai alur. Penolakan memerlukan alasan; penyelesaian memerlukan tanggapan akhir.
- Menetapkan dan memperbarui rencana tindak lanjut: penanggung jawab, tindakan, dan target tanggal.
- Menambahkan tanggapan perkembangan yang dapat dibaca pelapor, tanpa mengubah status secara otomatis.
- Membuka rekap seluruh status; ekspor CSV berisi seluruh hasil filter. Cetak/PDF menggunakan dialog print browser dan hanya mencetak halaman tabel yang sedang tampil.

### Aturan isian dan status

| Data | Aturan |
| --- | --- |
| Jenis laporan | Pengaduan atau aspirasi |
| Judul | Wajib, 5–150 karakter |
| Deskripsi | Wajib, 20–5.000 karakter; hindari data pribadi yang tidak perlu |
| Kategori | Wajib dan harus aktif |
| Tanggal kejadian | Opsional, tidak boleh di masa depan |
| Koordinat | Wajib; latitude -90 sampai 90 dan longitude -180 sampai 180 |
| Bukti baru | Wajib minimal satu gambar JPG/PNG; maksimal tiga gambar total, 5 MB per gambar |
| Rencana tindak lanjut | Wajib ketika laporan mulai Diproses: penanggung jawab, tindakan, tanggal target |
| Penolakan/penyelesaian | Catatan alasan penolakan atau tanggapan akhir wajib |

Laporan lama yang belum mempunyai gambar atau koordinat tetap tersimpan; bila diedit, pelapor diminta melengkapi persyaratan laporan baru.

### Peta dan privasi

- Pusat peta berada di sekitar kantor Desa Pacet sebagai **tampilan awal**, bukan lokasi laporan yang otomatis dipilih.
- Lokasi perangkat memerlukan izin pengguna dan browser yang mendukung geolocation; gunakan HTTPS atau `localhost`.
- Jika peta atau GPS tidak tersedia, koordinat tetap dapat dimasukkan manual. Tile peta memerlukan koneksi internet.
- Laporan dan bukti hanya dapat diakses pemilik laporan serta admin melalui aplikasi. File disimpan privat, bukan di direktori publik.
- Gambar JPEG/PNG dapat dipratinjau di halaman detail dan dibuka ukuran penuhnya; unduhan tetap melewati otorisasi laporan.
- Tidak ada geofence/batas poligon desa karena data batas administratif tidak disediakan.

## Galeri tangkapan layar

Tangkapan layar browser dibuat dari aplikasi yang berjalan pada viewport desktop 1440 px dan mobile 360 px. Alur dokumentasi menggunakan akun demo dan data sintetis; nama/laporan pada gambar bukan laporan warga nyata. Berkas PNG berikut dimaksudkan sebagai dokumentasi versi aplikasi saat ini dan boleh dimasukkan ke repository.

<details open>
<summary>Landing, login, dan registrasi</summary>

| Landing | Login | Registrasi |
| --- | --- | --- |
| ![Landing Aspirasiku](docs/screenshots/01-landing.png) | ![Login](docs/screenshots/16-login.png) | ![Registrasi](docs/screenshots/17-register.png) |

</details>

<details open>
<summary>Dashboard dan navigasi laporan admin</summary>

| Dashboard desktop | Dashboard mobile | Daftar laporan |
| --- | --- | --- |
| ![Dashboard admin](docs/screenshots/02-dashboard-admin.png) | ![Dashboard mobile](docs/screenshots/03-dashboard-mobile.png) | ![Daftar laporan](docs/screenshots/04-laporan.png) |

| Kategori | Rekap, filter, cetak, dan ekspor | Dashboard sesudah alur demo |
| --- | --- | --- |
| ![Kelola kategori](docs/screenshots/05-kategori.png) | ![Rekap laporan](docs/screenshots/06-rekap.png) | ![Dashboard akhir](docs/screenshots/12-dashboard-final.png) |

</details>

<details open>
<summary>Pelaporan, lokasi, bukti, dan tindak lanjut</summary>

| Form desktop | Form mobile | Detail pelapor |
| --- | --- | --- |
| ![Form laporan](docs/screenshots/07-form-laporan.png) | ![Form laporan mobile](docs/screenshots/08-form-mobile.png) | ![Detail laporan pelapor](docs/screenshots/09-detail-pelapor.png) |

| Detail dan tindakan admin | Tracking selesai | Tracking mobile |
| --- | --- | --- |
| ![Detail laporan admin](docs/screenshots/10-detail-admin.png) | ![Tracking laporan selesai](docs/screenshots/11-tracking-selesai.png) | ![Tracking mobile](docs/screenshots/19-tracking-mobile.png) |

| Rencana tindak lanjut admin |
| --- |
| ![Rencana tindak lanjut](docs/screenshots/rencana-admin.png) |

| Rencana tindak lanjut pada akun pelapor (mobile) |
| --- |
| ![Rencana tindak lanjut mobile](docs/screenshots/rencana-pelapor-mobile.png) |

| Preview bukti oleh pelapor | Preview bukti oleh admin |
| --- | --- |
| ![Bukti laporan pada akun pelapor](docs/screenshots/foto-pelapor.png) | ![Bukti laporan pada akun admin](docs/screenshots/foto-admin.png) |

</details>

<details>
<summary>Profil, panduan, dan peta laporan Pacet</summary>

| Profil admin | Profil pelapor | Panduan desktop |
| --- | --- | --- |
| ![Profil admin](docs/screenshots/13-profil-admin.png) | ![Profil pelapor](docs/screenshots/18-profil-pelapor.png) | ![Panduan desktop](docs/screenshots/14-panduan-desktop.png) |

| Panduan mobile | Form dan peta Pacet desktop | Form dan peta Pacet mobile |
| --- | --- | --- |
| ![Panduan mobile](docs/screenshots/15-panduan-mobile.png) | ![Peta Pacet desktop](docs/screenshots/pacet-form-desktop.png) | ![Peta Pacet mobile](docs/screenshots/pacet-form-mobile.png) |

| Panduan lokasi Pacet |
| --- |
| ![Panduan lokasi Pacet](docs/screenshots/pacet-help-mobile.png) |

</details>

## Alur penanganan laporan

```mermaid
stateDiagram-v2
    [*] --> Diajukan: Pelapor mengirim laporan
    Diajukan --> Terverifikasi: Admin memverifikasi
    Diajukan --> Ditolak: Admin memberi alasan
    Diajukan --> Dibatalkan: Pelapor membatalkan
    Terverifikasi --> Diproses: Admin menetapkan rencana
    Diproses --> Selesai: Admin mengisi tanggapan akhir
    Ditolak --> [*]
    Dibatalkan --> [*]
    Selesai --> [*]
```

Status **Selesai**, **Ditolak**, dan **Dibatalkan** bersifat terminal. Status, aktor, waktu, dan catatan perubahan disimpan sebagai riwayat. Proses perubahan menggunakan transaksi dan row lock untuk mencegah transisi bersamaan yang tidak konsisten.

## Hak akses

| Kemampuan | Pelapor | Admin |
| --- | :---: | :---: |
| Membuat dan melihat laporan | Laporan sendiri | — |
| Mengedit atau membatalkan laporan Diajukan | Ya | — |
| Mengakses bukti dan koordinat | Laporan sendiri | Semua laporan |
| Mengelola kategori | — | Ya |
| Memverifikasi dan menindaklanjuti laporan | — | Ya |
| Dashboard global, rekap, dan ekspor CSV | — | Ya |

Registrasi publik hanya membuat akun pelapor. Hak akses admin diperiksa di backend; pengguna tidak dapat menjadikan dirinya admin melalui data form registrasi.

## Kategori awal

Seeder menyediakan tujuh kategori berikut. Admin dapat mengelola kategori dari aplikasi.

| # | Kategori |
| ---: | --- |
| 1 | Jalan dan Fasilitas Umum |
| 2 | Pelayanan Desa |
| 3 | Teknologi Informasi |
| 4 | Kebersihan |
| 5 | Keamanan |
| 6 | Administrasi |
| 7 | Lainnya |

## Teknologi

| Bagian | Teknologi |
| --- | --- |
| Backend | PHP 8.2+, Laravel 12, Composer |
| UI | Blade, HTML, CSS, JavaScript |
| Komponen UI | Bootstrap (aset lokal) |
| Peta | Leaflet (aset lokal), tile OpenStreetMap |
| Database | SQLite untuk setup lokal; MySQL/MariaDB juga didukung |
| File | Laravel local private filesystem; isi lampiran juga dipersistenkan di database |
| Pengujian | PHPUnit melalui `php artisan test` |

Aplikasi dirender menggunakan Blade dan tidak memerlukan SPA, Vite, atau Node.js untuk dijalankan. Peta tetap memerlukan internet untuk memuat tile OpenStreetMap.

## Keamanan dan batas penggunaan

- Login dan registrasi dibatasi dengan rate limit. Login memakai session Laravel; role tidak dapat dipilih pada registrasi publik.
- Policy memeriksa kepemilikan laporan saat membaca, mengubah, dan mengunduh bukti. Rute admin dilindungi middleware.
- Validasi dilakukan pada backend. Output teks ditampilkan melalui escaping Blade; ekspor CSV mengamankan sel yang berpotensi ditafsirkan sebagai formula spreadsheet.
- Upload menerima gambar JPEG/PNG saja, membatasi jumlah dan ukuran, serta memakai nama penyimpanan acak. Preview membatasi MIME gambar, memberi `nosniff`, dan memakai cache privat.
- Perubahan status, riwayat, tindak lanjut, dan penyimpanan lampiran menggunakan transaksi database; status dikunci ketika diperbarui.
- Header keamanan aplikasi menambahkan `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, serta kebijakan `Cache-Control` privat.
- Sistem tidak menyediakan notifikasi push/email, pelaporan anonim, PDF server untuk seluruh hasil, atau geofence administratif.

Fitur keamanan aplikasi bukan pengganti HTTPS, pengelolaan akun operasional, kebijakan retensi, backup aman, patch dependency, dan pemeriksaan keamanan sebelum deployment.

## Rute aplikasi

| Area | Rute utama | Fungsi |
| --- | --- | --- |
| Publik | `GET /`, `GET /login`, `POST /login`, `GET /register`, `POST /register` | Landing, masuk, dan registrasi |
| Akun | `POST /logout`, `GET/PATCH /profile`, `GET /help` | Keluar, profil, dan panduan |
| Pelapor | `GET /dashboard`, `GET /complaints`, `GET /complaints/create`, `POST /complaints` | Dashboard personal, daftar, dan kirim laporan |
| Pelapor | `GET /complaints/{id}`, `GET /complaints/{id}/edit`, `PATCH /complaints/{id}`, `PATCH /complaints/{id}/cancel` | Detail, edit, dan batalkan laporan sendiri |
| Bukti | `GET /attachments/{id}` | Preview/unduh bukti setelah otorisasi |
| Admin | `GET /admin/dashboard`, `GET /admin/complaints`, `GET /admin/complaints/{id}` | Dashboard dan pengelolaan laporan |
| Admin | `PATCH /admin/complaints/{id}/status`, `PATCH /admin/complaints/{id}/follow-up`, `POST /admin/complaints/{id}/responses` | Status, rencana tindak lanjut, dan tanggapan |
| Admin | `GET /admin/categories`, `POST /admin/categories`, `PATCH/DELETE /admin/categories/{id}` | CRUD kategori |
| Admin | `GET /admin/reports`, `GET /admin/reports/export` | Rekap, cetak browser, dan ekspor CSV |

Semua halaman pelapor/admin memerlukan autentikasi; rute admin memerlukan role admin. `/admin/dashboard` mengarahkan ke dashboard bersama yang menampilkan data global bagi admin dan data milik sendiri bagi pelapor.

## Diagram proyek

Diagram tersedia sebagai PNG untuk laporan dan SVG untuk diperbesar tanpa kehilangan kualitas:

| Diagram | PNG | SVG |
| --- | --- | --- |
| Use case | [UseCase.png](03_DOKUMENTASI/UseCase.png) | [UseCase.svg](03_DOKUMENTASI/UseCase.svg) |
| Activity laporan | [ActivityDiagram.png](03_DOKUMENTASI/ActivityDiagram.png) | [ActivityDiagram.svg](03_DOKUMENTASI/ActivityDiagram.svg) |
| ERD | [ERD.png](03_DOKUMENTASI/ERD.png) | [ERD.svg](03_DOKUMENTASI/ERD.svg) |

Use case membedakan Guest, Pelapor, dan Admin. Activity diagram mengikuti validasi aktual, status terminal, alasan penolakan, rencana wajib saat mulai Diproses, serta tanggapan akhir saat Selesai.

### Diagram data

```mermaid
erDiagram
    USERS ||--o{ COMPLAINTS : mengirim
    CATEGORIES ||--o{ COMPLAINTS : mengelompokkan
    COMPLAINTS ||--o{ ATTACHMENTS : memiliki
    COMPLAINTS ||--o{ RESPONSES : menerima
    USERS ||--o{ RESPONSES : admin
    COMPLAINTS ||--o{ STATUS_HISTORIES : mencatat
    USERS ||--o{ STATUS_HISTORIES : mengubah

    USERS {
        bigint id PK
        string name
        string email UK
        string role
    }
    CATEGORIES {
        bigint id PK
        string name UK
        text description
        boolean is_active
    }
    COMPLAINTS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string ticket_number UK
        string type
        string title
        text description
        string status
        decimal latitude
        decimal longitude
        string follow_up_assignee
        date follow_up_due_on
    }
    ATTACHMENTS {
        bigint id PK
        bigint complaint_id FK
        string original_name
        string mime_type
        bigint file_size
        blob file_contents
    }
    RESPONSES {
        bigint id PK
        bigint complaint_id FK
        bigint admin_id FK
        text message
    }
    STATUS_HISTORIES {
        bigint id PK
        bigint complaint_id FK
        bigint changed_by FK
        string previous_status
        string new_status
        text notes
    }
```

Enam tabel domain utama adalah `users`, `categories`, `complaints`, `attachments`, `responses`, dan `status_histories`. Laravel juga menggunakan tabel infrastruktur seperti `migrations`, `sessions`, `cache`, dan `jobs`. Lampiran menyimpan metadata, salinan isi file untuk ketahanan preview, serta file pada disk privat.

## Menjalankan secara lokal

### Persyaratan

- PHP **8.2 atau lebih baru** dengan ekstensi PDO untuk SQLite atau MySQL, `fileinfo`, `mbstring`, dan ekstensi standar Laravel.
- Composer.
- Browser modern. Koneksi internet diperlukan untuk tile peta; lokasi perangkat membutuhkan izin browser.

Versi yang digunakan saat verifikasi proyek: PHP 8.3.16, Laravel 12.77.0, dan MariaDB 10.4.32.

### Instalasi baru dengan SQLite

Jalankan perintah berikut dari direktori hasil clone:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate

if (-not (Test-Path 'database\database.sqlite')) {
    New-Item -ItemType File 'database\database.sqlite' | Out-Null
}

php artisan migrate --seed
```

Jika file `.env` sudah ada, jangan menimpanya; pastikan `APP_KEY` sudah diatur. `.env.example` menggunakan SQLite. `migrate --seed` membuat tabel, akun demo, dan kategori awal. Seeder akun demo menolak berjalan di `APP_ENV=production`.

Jalankan server pengembangan:

```powershell
php -d upload_max_filesize=5M -d post_max_size=20M artisan serve --host=127.0.0.1 --port=8088
```

Buka <http://127.0.0.1:8088>.

### Akun demo lokal

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | `admin@aspirasiku.test` | `Aspirasiku123!` |
| Pelapor | `pelapor@aspirasiku.test` | `Aspirasiku123!` |

Kredensial tersebut hanya untuk demo lokal. **Ganti atau nonaktifkan sebelum deployment** dan jangan gunakan kredensial demo untuk layanan nyata.

### Menggunakan MySQL/MariaDB

Buat database kosong, lalu atur `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aspirasiku
DB_USERNAME=nama_user_database
DB_PASSWORD=kata_sandi_database
```

Setelah itu jalankan `php artisan migrate --seed`. Gunakan database dan akun khusus aplikasi; jangan arahkan proses instalasi atau pengujian ke database produksi.

## Data demo dan backup

- Instalasi baru hanya membuat akun demo dan tujuh kategori. Laporan nyata maupun foto kejadian **tidak dibuat otomatis**.
- `PacetDemoReportsSeeder` dapat mengisi dataset demonstrasi sintetis (12 laporan, 20 gambar skematis, riwayat status, dan tanggapan). Dataset ini hanya untuk demo; gambar dan titik koordinatnya bukan bukti kejadian nyata.
- Seeder demonstrasi tersebut hanya berjalan di `APP_ENV=local` dengan database bernama `aspirasiku_pbkk_fp_2026` (setup demo MySQL/MariaDB) dan menghapus data laporan sebelumnya pada database itu. Jangan jalankan pada SQLite default, database lain, atau database yang berisi data yang ingin dipertahankan.
- `database/database.sql` adalah dump/snapshot database demo, bukan pengganti migration untuk instalasi baru. Impor hanya ke database kosong; jangan mengimpor dump lalu menjalankan migration/seed pada database yang sama.
- `02_DATABASE/database.sql` adalah referensi schema-only tanpa record data; instalasi aplikasi tetap menggunakan migration Laravel.
- Untuk memindahkan data beserta file, backup database **dan** `storage/app/private`. File tidak boleh dipindahkan ke webroot/public.
- Jangan commit `.env`, kredensial database, laporan warga, file bukti asli, session, log, atau backup berisi data nyata.

Untuk membuat dataset sintetis, siapkan database MySQL/MariaDB lokal **khusus** bernama `aspirasiku_pbkk_fp_2026`, atur `DB_CONNECTION=mysql` dan `DB_DATABASE=aspirasiku_pbkk_fp_2026` di `.env`, lalu jalankan migration dan seeder:

```powershell
php artisan migrate --seed
php artisan db:seed --class=PacetDemoReportsSeeder --force
```

Perintah ini mengganti laporan, lampiran, tanggapan, dan riwayat di database demo yang ditentukan. Pastikan database benar-benar lokal dan boleh dikosongkan sebelum menjalankannya.

Contoh backup MySQL/MariaDB ke file lokal:

```powershell
mysqldump --host=127.0.0.1 --user=NAMA_USER --password --single-transaction --result-file=database\backup.sql NAMA_DATABASE
```

Simpan backup di lokasi privat, bukan di repository.

## Pengujian

Jalankan suite utama menggunakan SQLite in-memory:

```powershell
php artisan test
```

Hasil verifikasi saat README ini diperbarui: **27 test lulus, 220 assertion**. Cakupan mencakup autentikasi dan rate limit, otorisasi role/kepemilikan, kategori, validasi gambar dan koordinat, siklus status, rencana tindak lanjut, transaksi dan pembersihan file saat gagal, serta akses preview bukti.

Untuk menguji di MariaDB/MySQL, siapkan **database test kosong dan khusus** bernama sesuai konfigurasi `phpunit.mysql.xml`, lalu jalankan:

```powershell
php vendor/phpunit/phpunit/phpunit --configuration=phpunit.mysql.xml --testdox
```

Jangan gunakan database demo/prod untuk suite MariaDB. Hasil uji terukur dan skrip tambahan berada di `docs/tests-sqlite.txt`, `docs/tests-mariadb.txt`, `docs/concurrency-results.json`, dan `docs/performance-results.json`.

Hasil browser saat capture: 21 screenshot alur utama tanpa overflow dan tanpa error JavaScript; pemeriksaan preview bukti berhasil untuk admin/pelapor; pemeriksaan peta Pacet mencatat 4 viewport/check tanpa error. Data hasil run disimpan di `docs/browser-results.json`, `docs/photo-browser-results.json`, dan `docs/pacet-browser-results.json`.

Pemeriksaan browser menyaratkan Node.js, Chrome, PHP CLI, GD, server lokal pada port 8088, dan akun demo. Jalankan pada database lokal **khusus** karena alur lengkap menambah satu laporan sintetis dan memproses statusnya:

```powershell
php artisan serve --host=127.0.0.1 --port=8088
node docs/browser-check.mjs --pacet
```

Untuk mengulang seluruh galeri screenshot serta alur CRUD/laporan:

```powershell
node docs/browser-check.mjs
Start-Sleep -Seconds 65
node docs/browser-check.mjs --photos
node docs/browser-check.mjs --pacet
```

Capture penuh mengubah database yang dilayani browser (membuat dan menyelesaikan satu laporan demonstrasi, serta membuat/menghapus kategori uji). Skrip login menerapkan rate limit lima percobaan per menit; contoh menunggu 65 detik sebelum capture berikutnya. `--photos` hanya membaca preview bukti dari laporan yang tersedia. Jangan jalankan pada database yang berisi data penting. `--pacet` hanya menguji peta, koordinat manual, izin geolocation, form required, dan bantuan.

## Struktur direktori

```text
app/
  Enums/                 Status dan aturan transisi
  Http/Controllers/      Handler halaman dan aksi aplikasi
  Http/Middleware/       Pembatasan akses admin dan header keamanan
  Http/Requests/         Validasi input
  Models/                Model domain
  Policies/              Otorisasi akses laporan
  Services/              Transaksi dan lifecycle laporan
database/
  migrations/            Skema database
  seeders/               Akun/kategori demo dan dataset demonstrasi
02_DATABASE/             Schema-only SQL dan catatan database
03_DOKUMENTASI/          PNG/SVG use case, activity diagram, dan ERD
docs/
  screenshots/           Capture UI versi Desa Pacet (disertakan di Git)
  *-results.json         Hasil uji browser/performa/restore
public/
  aspirasi.svg            Logo aplikasi
  favicon.svg             Favicon dengan ikon percakapan
  css/ js/                Aset frontend lokal, Bootstrap, dan Leaflet
resources/views/         Halaman dan komponen Blade
routes/web.php            Rute aplikasi
tests/                    Feature test dan unit test
```

## Catatan deployment

Aspirasiku saat ini dibuat untuk pembelajaran dan demo, bukan sistem layanan publik yang siap produksi. Sebelum digunakan sungguhan, lakukan peninjauan keamanan dan privasi, tetapkan kebijakan retensi data, siapkan backup/restore, gunakan HTTPS, atur `APP_DEBUG=false`, kredensial unik, akun admin terbatas, serta batas upload pada PHP dan web server. Pastikan atribusi dan kebijakan penggunaan tile OpenStreetMap dipatuhi.

### Demo gratis di Render

Repository menyediakan `render.yaml` dan Dockerfile untuk demo Laravel 12 di Render Free. Render akan tidur setelah tidak menerima traffic, sehingga request pertama bisa lambat. TiDB Cloud Starter dipakai sebagai database MySQL-compatible eksternal; kuota gratisnya terbatas dan dapat berubah. Ini untuk demo tugas dengan data sintetis saja, bukan layanan produksi atau penyimpanan laporan warga nyata.

1. Buat akun Render dan TiDB Cloud Starter. Buat cluster MySQL-compatible di TiDB, lalu buat schema kosong, misalnya dengan `CREATE DATABASE aspirasiku;` di SQL Editor TiDB.
2. Dari Render, pilih **New > Blueprint** dan sambungkan repository `HaritsRambang/FinalProject_Aspirasiku`. Render membaca `render.yaml`; buat service dari blueprint tersebut.
3. Isi variabel rahasia yang diminta Render dengan nilai dari TiDB: `APP_KEY`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. Buat `APP_KEY` lokal dengan PHP CLI menggunakan `php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"`; salin hasilnya langsung ke Render dan jangan commit atau kirim nilainya ke chat. Pastikan endpoint TiDB memakai TLS. Blueprint mengarahkan PDO ke CA bundle sistem di container.
4. Pada TiDB, izinkan koneksi hanya dari rentang outbound IP region Render yang dipilih, bukan membuka akses ke semua alamat jika dapat dihindari. TiDB Starter menggunakan port `4000`; username koneksi dapat mengandung prefix cluster sesuai petunjuk di dashboard TiDB.
5. Setelah deploy berhasil dan migration selesai, registrasikan akun melalui aplikasi. Untuk menjadikan akun tersebut admin, jalankan query berikut sekali di SQL editor TiDB dengan email akunmu sendiri:

   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'EMAIL_AKUNMU' AND role = 'user';
   ```

6. Tambahkan kategori melalui aplikasi admin sebelum menguji pengiriman laporan. Uji pendaftaran/login, buat kategori, kirim laporan sintetis dengan gambar, preview/unduh bukti, dan alur status. Lampiran baru juga disimpan di database sehingga tetap terbaca setelah container Render tidur atau redeploy.

Jangan jalankan `migrate --seed` atau demo seeder di production. Entrypoint Render menjalankan `php artisan migrate --force` saat container mulai, tanpa membuat akun demo. Database tetap memerlukan backup terpisah; free tier bukan jaminan retensi maupun availability. Jangan lanjutkan bila konfigurasi TiDB tidak menyediakan TLS atau bila data yang dimasukkan bersifat pribadi/nyata.
