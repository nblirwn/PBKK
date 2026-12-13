# Hands-on Pertemuan 9

Aplikasi web GoCourt, sistem pemesanan lapangan olahraga dengan CodeIgniter 4

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NRP** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

## Penjelasan

GoCourt adalah aplikasi web pemesanan lapangan olahraga yang dibangun di atas CodeIgniter 4 dengan pola MVC. Penyewa menelusuri katalog lapangan, mengajukan booking dengan tanggal, jam mulai, dan durasi, lalu memantau status pengajuannya dari halaman riwayat. Pengelola mengelola data lapangan beserta foto, kategori, dan seluruh booking yang masuk. Sistem menolak dua booking pada jadwal yang sama lewat perhitungan iraman menit, membatasi durasi maksimal 4 jam, dan membatasi maksimal 3 booking aktif per penyewa. Database memakai SQLite sehingga aplikasi berjalan tanpa MySQL, dan web server bawaan PHP dijalankan lewat `php spark serve`.

## Fitur

| Halaman | Fitur |
| --- | --- |
| Beranda | Panel pengantar, tiga angka statistik, daftar kategori dengan jumlah lapangan, serta enam lapangan terbaru |
| Katalog | Pencarian berdasarkan nama atau deskripsi, filter kategori, pagination, dan detail lapangan lewat slug yang menghasilkan 404 bila slug tidak dikenal |
| Login | Satu halaman masuk untuk kedua peran dengan `password_verify`, regenerasi sesi setelah login, dan pengalihan kembali ke halaman yang sebelumnya dibuka |
| Dashboard Pengelola | Empat kartu statistik, grafik booking per bulan dan lapangan per kategori dengan Chart.js, serta daftar lima pengajuan pending terbaru |
| Data Lapangan | CRUD lengkap dengan pencarian, filter kategori, unggahan foto JPG, PNG, atau WEBP maksimal 2 MB dengan nama acak, serta penolakan penghapusan lapangan yang masih punya riwayat booking |
| Kategori | Tambah dan hapus kategori, penghapusan ditolak bila kategori masih berisi lapangan |
| Kelola Booking | Filter per status beserta jumlahnya, tombol Approve, Reject, dan Complete yang perpindahan statusnya dibatasi oleh `BookingModel::TRANSITIONS` |
| Dashboard Penyewa | Empat kartu statistik, daftar booking aktif, dan daftar lapangan populer |
| Booking Penyewa | Pengajuan booking dengan validasi tanggal, durasi, batas booking aktif, pengecekan jadwal bentrok, pembatalan booking yang masih pending, dan riwayat yang dapat disaring per status |
| Hak Akses | Filter `auth` untuk memaksa login dan filter `role` untuk membatasi panel per peran, member yang membuka `/admin` mendapat 403, booking milik penyewa lain menghasilkan 404 |

## Struktur Folder

```
p9/
├── app/
│   ├── Config/
│   │   ├── Routes.php
│   │   ├── Site.php
│   │   └── Filters.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── HomeController.php
│   │   ├── WelcomeController.php
│   │   ├── PageController.php
│   │   ├── VenueController.php
│   │   ├── AuthController.php
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── VenueController.php
│   │   │   ├── CategoryController.php
│   │   │   └── BookingController.php
│   │   └── Member/
│   │       ├── DashboardController.php
│   │       └── BookingController.php
│   ├── Filters/
│   │   ├── AuthFilter.php
│   │   └── RoleFilter.php
│   ├── Helpers/
│   │   └── app_helper.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── CategoryModel.php
│   │   ├── VenueModel.php
│   │   └── BookingModel.php
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/InitialSeeder.php
│   └── Views/
│       ├── layouts/
│       ├── partials/
│       ├── home/, venues/, pages/, auth/, welcome/
│       ├── admin/
│       ├── member/
│       └── errors/
├── public/
│   ├── index.php
│   ├── uploads/venues/
│   └── assets/css/
├── writable/gocourt.sqlite
└── .env
```

## Penjelasan Tiap File

### .env

Berkas ini menyimpan seluruh konfigurasi aplikasi di luar kode sehingga perubahan lingkungan tidak perlu menyentuh satu baris pun di dalam controller maupun model. Memuat `CI_ENVIRONMENT` yang diset development agar error tampil di layar, `app.indexPage` yang dikosongkan supaya URL tidak memuat `index.php`, zona waktu Asia/Jakarta, koneksi SQLite yang menunjuk ke `writable/gocourt.sqlite`, dan nama cookie sesi `gocourt_session`. Mengubah driver di berkas ini ke MySQLi cukup untuk memindahkan aplikasi ke MySQL tanpa menyentuh kode.

### app/Config/Routes.php

Seluruh URL didaftarkan eksplisit karena auto routing dimatikan lewat `setAutoRoute(false)`, sehingga setiap halaman jelas siapa controllernya. Halaman publik, login, dan katalog berdiri sendiri, sementara grup `admin` dibungkus filter `auth` dan `role:admin` serta grup `member` dibungkus `auth` dan `role:member` dengan namespace controller yang terpisah. Rute `set404Override` mengarahkan URL tak dikenal ke view `errors/notfound` agar halaman 404 tampil seragam dengan desain aplikasi.

### app/Config/Site.php

Berkas ini adalah konfigurasi turunan `BaseConfig` yang menyimpan nama aplikasi beserta dua batasan aturan main yang dipakai di beberapa controller. `maxDurationHours` bernilai 4 membatasi lama sewa dalam satu booking, sedangkan `maxActiveBookings` bernilai 3 membatasi jumlah booking berstatus pending dan approved yang boleh dimiliki satu penyewa. Controller membaca nilainya lewat `config(Site::class)` sehingga mengubah batasan cukup di satu tempat.

### app/Config/Filters.php

Berkas ini memuat pendaftaran alias untuk seluruh filter bawaan framework ditambah dua alias baru yang dibuat khusus untuk kebutuhan autentikasi aplikasi. Alias `auth` menunjuk ke `App\Filters\AuthFilter` dan alias `role` menunjuk ke `App\Filters\RoleFilter`, sehingga penulisan di Routes cukup `role:admin` tanpa menyebut nama class lengkap.

### app/Filters/AuthFilter.php

Kelas ini memiliki method `before` yang memeriksa `session('user_id')` pada setiap request dan langsung meloloskannya bila sesi login sudah tersedia. Untuk request GET yang belum login, URL yang sedang dibuka disimpan ke sesi sebagai `redirect_url`, lalu pengguna dialihkan ke `/login` beserta pesan peringatan. Setelah login berhasil, `AuthController` membaca kembali nilai tersebut dan mengembalikan pengguna ke halaman yang semula dituju.

### app/Filters/RoleFilter.php

Kelas ini menerima daftar peran yang diizinkan dari argumen route seperti `role:admin`, lalu membandingkannya dengan nilai `session('user_role')` pada setiap request. Bila tidak cocok, respons 403 dikembalikan dengan isi view `errors/forbidden` yang menerima daftar peran diizinkan untuk ditampilkan. View tersebut memanggil `helper('app_helper')` di baris pertama karena filter berjalan sebelum controller sehingga helper belum termuat.

### app/Helpers/app_helper.php

Berkas ini berisi kumpulan fungsi bantu untuk tampilan yang dipakai secara berulang di banyak halaman maupun di dalam pesan controller. `rupiah` memformat angka menjadi Rp dengan pemisah ribuan tanpa desimal. `booking_badge` memetakan tiap status ke kelas badge Bootstrap dan `booking_label` memetakannya ke label yang mudah dibaca. `month_label` mengubah kunci `Y-m` menjadi nama bulan singkat untuk label grafik. Helper dimuat otomatis lewat properti `$helpers` pada `BaseController`, dan `errors/forbidden` memuatnya manual karena dieksekusi dari filter.

### app/Controllers/BaseController.php

Berkas ini adalah controller dasar yang diwarisi seluruh controller aplikasi, baik controller publik maupun controller di dalam panel admin dan panel member. Properti `$helpers` diisi `app_helper`, `form`, `text`, dan `url` sehingga `helper()` pada `initController` memuat semuanya sekali di awal dan setiap view maupun controller dapat memakai fungsi tersebut tanpa memuat ulang.

### app/Controllers/HomeController.php

Controller ini menangani beranda publik yang menjadi halaman pertama yang dilihat pengunjung sebelum menekan salah satu kategori maupun kartu lapangan. Mengambil rekap kategori dari `CategoryModel::withVenueCount`, enam lapangan terbaru lewat `orderBy` id terbesar dengan `limit(6)`, serta dua angka statistik berupa total lapangan dan total booking. Semua data diteruskan ke `home/index` yang menggabungkannya dalam satu halaman.

### app/Controllers/WelcomeController.php

Controller ini menangani halaman pengenalan yang dirancang untuk memperlihatkan kondisi aplikasi beserta struktur foldernya dalam satu tampilan. Menyusun array `runtime` berisi konstanta `CodeIgniter::CI_VERSION`, `PHP_VERSION`, `app_timezone()`, dan nama database yang sedang terhubung dari `db_connect()->getDatabase()`. Array `folders` berisi penjelasan folder `app`, `public`, `writable`, `vendor`, dan `tests` yang dirender menjadi kartu penjelasan di view welcome.

### app/Controllers/PageController.php

Controller ini menangani halaman About yang menjelaskan aplikasi serta halaman Contact yang menyediakan formulir pesan dengan validasi. `sendMessage` memvalidasi form kontak dengan `validateData` dan aturan `required`, `valid_email`, serta panjang minimal. Bila validasi gagal, pengguna dialihkan kembali dengan input lama dan daftar error, bila berhasil muncul pesan sukses lewat flash session karena demo ini tidak menyimpan pesan ke database.

### app/Controllers/VenueController.php

Controller ini menangani katalog lapangan yang dapat diakses semua pengunjung tanpa perlu login terlebih dahulu. `index` membaca parameter `q` dan `category` dari query string, meneruskannya ke `VenueModel::search`, lalu memanggil `paginate(9)` dan mengoper pager ke view untuk link halaman. `show` mencari lapangan lewat slug dan melempar `PageNotFoundException` bila hasilnya null sehingga server mengembalikan 404 lewat override kustom, disertai tiga lapangan lain pada kategori yang sama sebagai rekomendasi.

### app/Controllers/AuthController.php

Controller ini menangani proses masuk yang dipakai bersama oleh kedua peran melalui satu halaman login yang sama. `attempt` mencari user lewat `findByUsername`, memverifikasi password dengan `password_verify`, dan menolak dengan pesan yang sama baik username maupun password yang salah agar tidak membocorkan keberadaan akun. Setelah lolos, `session()->regenerate(true)` mengganti ID sesi untuk mencegah session fixation sebelum `user_id`, `user_name`, dan `user_role` disimpan. Tujuan akhir diambil dari `redirect_url` bila ada, selain itu ke dashboard sesuai peran.

### app/Controllers/Admin/DashboardController.php

Menghitung empat angka, yaitu jumlah lapangan, jumlah kategori, jumlah member, dan jumlah booking berstatus pending. Data grafik disiapkan dari `BookingModel::monthlyCounts(6)` yang menghasilkan enam bulan terakhir termasuk bulan berjalan, serta rekap jumlah lapangan tiap kategori. Controller juga mengambil lima booking pending terurut tanggal terdekat. View mengirim data ini ke Chart.js lewat `json_encode`.

### app/Controllers/Admin/VenueController.php

Class ini menggabungkan CRUD lapangan sekaligus seluruh penanganan unggahan foto dalam satu tempat agar aturan simpan tidak terpecah di dua tempat. Method privat `save` dipakai bersama oleh `create` dan `update`, mengisi slug otomatis dari nama bila dikosongkan dengan `url_title`, lalu menjalankan validasi model ditambah aturan foto `uploaded` untuk data baru dan `max_size` 2048, `is_image`, `mime_in`, serta `ext_in` untuk semua unggahan. `storePhoto` memindahkan berkas ke `public/uploads/venues` dengan nama dari `getRandomName()`, dan foto lama baru dihapus setelah data berhasil disimpan supaya gagal simpan tidak merusak foto yang sudah ada. `delete` menolak bila `BookingModel` masih menemukan riwayat booking untuk lapangan tersebut.

### app/Controllers/Admin/CategoryController.php

Tambah kategori dengan validasi `is_unique` pada nama, dan hapus kategori yang hitungan lapangannya sudah dicek dahulu. Bila `VenueModel` masih menemukan lapangan pada kategori tersebut, penghapusan ditolak dengan pesan yang menyebut jumlahnya, sehingga tidak ada lapangan yang kehilangan kategori karena penghapusan paksa.

### app/Controllers/Admin/BookingController.php

Controller ini menangani daftar booking yang dilihat oleh pengelola beserta seluruh aksi perubahan status yang tersedia pada setiap baris. `index` membaca filter status dari query string, meneruskannya ke query, dan menghitung jumlah tiap status dengan satu `groupBy` untuk tab filter di view. `updateStatus` mengambil status sekarang dari database, mencocokkan target dengan `BookingModel::TRANSITIONS`, dan menolak dengan pesan yang menyebut kedua status bila perpindahan tidak sah. Karena member tidak bisa mencapai route ini, hanya pengelola yang bisa mengubah status.

### app/Controllers/Member/DashboardController.php

Controller ini menyusun data dashboard penyewa, dan semua query di dalamnya selalu disaring dengan `user_id` yang diambil dari sesi login. Menghitung total booking, jumlah berstatus pending, dan jumlah berstatus approved, mengambil lima booking aktif terdekat dengan `whereIn` status pending dan approved diurutkan dari tanggal paling dekat, serta lima lapangan untuk daftar populer.

### app/Controllers/Member/BookingController.php

Controller ini menangani pengajuan booking baru oleh penyewa dengan rantai validasi berlapis di dalam method `create`. Urutan pemeriksaannya adalah aturan model, tanggal tidak boleh lampau, durasi tidak boleh melebihi `maxDurationHours`, jumlah booking aktif tidak boleh mencapai `maxActiveBookings`, dan terakhir `hasConflict` yang membandingkan rentang menit booking baru dengan semua booking pending, approved, dan completed pada lapangan serta tanggal yang sama. Semua kegagalan mengembalikan pesan spesifik ke form dengan input lama. Query riwayat dan pembatalan selalu menyertakan `user_id` milik sesi, sehingga ID booking milik pengguna lain menghasilkan 404, dan `cancel` hanya mengizinkan status `pending`.

### app/Models/UserModel.php

Model ini mewakili tabel `users` dengan `allowedFields` berisi name, username, password, dan role beserta aturan validasi untuk setiap kolomnya. Aturan validasi memakai `is_unique[users.username,id,{id}]` agar username tidak dianggap duplikat pada data yang sedang diedit. Callback `hashPassword` terpasang di `beforeInsert` dan `beforeUpdate`, mengubah nilai password menjadi hash `password_hash` sebelum disimpan, dan dilewati bila password kosong.

### app/Models/CategoryModel.php

Model ini mewakili tabel `categories` dengan aturan validasi yang mewajibkan nama terisi, minimal tiga karakter, dan tidak boleh duplikat. Method `withVenueCount` melakukan join kiri ke `venues`, menghitung `COUNT(venues.id)`, dan mengelompokkannya dengan `groupBy` sehingga setiap baris kategori membawa jumlah lapangan di kolom `venue_count`. Hasilnya dipakai di beranda, katalog, dan panel admin.

### app/Models/VenueModel.php

Tabel `venues` dengan aturan yang mencakup slug unik, kategori yang harus ada di tabel `categories` lewat `is_not_unique`, dan format jam buka serta tutup dengan `regex_match` pola 24 jam. Method `withCategory` menjadi query dasar yang menggabungkan nama kategori ke setiap baris. Method `search` menerima kata kunci dan kategori, membungkus kata kunci dalam `groupStart` agar kondisi `like` pada nama dan deskripsi tidak merusak filter kategori, lalu mengurutkan berdasarkan nama. Katalog publik dan panel admin memakai method yang sama sehingga perilaku pencarian konsisten.

### app/Models/BookingModel.php

Model ini mewakili tabel `bookings` sekaligus menjadi tempat tersimpannya aturan alur bisnis yang paling sering dipakai di banyak controller. Konstanta `TRANSITIONS` mendefinisikan status yang sah setelah pending dan approved, dipakai oleh controller pengelola sebagai sumber tombol aksi sekaligus pemeriksa. Method `forUser` dan `findOwned` selalu menyaring `user_id` sehingga data milik pengguna lain tidak pernah keluar dari query. Method `hasConflict` mengubah jam mulai dan durasi menjadi rentang menit, mengambil semua booking aktif pada lapangan dan tanggal yang sama, lalu menguji perpotongan rentang satu per satu. Method `monthlyCounts` mengelompokkan booking dengan `substr(booking_date, 1, 7)` lalu mengisi bulan kosong dengan nilai nol agar grafik selalu punya enam batang, dan query ini sengaja dipilih agar berjalan sama di MySQL maupun SQLite.

### app/Database/Migrations

Folder ini memuat empat migration berurutan yang membuat tabel `users`, `categories`, `venues`, dan `bookings` beserta kunci dan relasinya. Kolom `username` dan `slug` diberi unique key, `venues.category_id` menjadi foreign key ke `categories` dengan aturan RESTRICT, serta `bookings.user_id` dan `bookings.venue_id` menjadi foreign key dengan aturan CASCADE. Tipe kolom status dan role sengaja memakai VARCHAR daripada ENUM supaya skema yang sama berjalan di MySQL dan SQLite tanpa penyesuaian.

### app/Database/Seeds/InitialSeeder.php

Mengisi 8 pengguna yang terdiri dari satu admin, satu member demo, dan enam member lain, 5 kategori olahraga, 10 lapangan dengan slug, tarif per jam, jam operasional, dan deskripsi, serta 20 booking yang statusnya tersebar dari pending sampai cancelled. `mt_srand(2026)` dipanggil sebelum pembangkitan data acak supaya seed menghasilkan isi yang identik setiap kali dijalankan ulang.

### app/Views/layouts/public.php

Berkas ini adalah layout induk halaman publik yang memuat Bootstrap 5 dari CDN dan stylesheet kustom `assets/css/app.css` yang menjadi identitas visual aplikasi. Struktur body memakai flex kolom dengan `min-vh-100` agar footer selalu menempel di dasar halaman meski kontennya pendek, dengan partial navbar dan footer disisipkan di sekeliling `renderSection('content')`.

### app/Views/layouts/admin.php

Layout panel yang memuat SB Admin 2, Bootstrap 4, Font Awesome, jQuery, dan stylesheet kustom `assets/css/admin.css`. Kerangka wrapper sidebar dan content mengikuti struktur SB Admin 2, dengan partial sidebar dan admin navbar disisipkan di posisi yang benar. Section bernama `scripts` disediakan khusus agar halaman yang membutuhkan Chart.js dapat menaruh JavaScriptnya sebelum tag penutup body.

### app/Views/partials

`navbar.php` untuk navigasi publik yang menandai halaman aktif dengan `url_is()` dan mengganti area kanan antara tombol Sign in dan nama pengguna sesuai sesi. `footer.php` berisi satu baris identitas aplikasi. `flash.php` merender pesan sukses, error, dan validation errors dalam dua varian, Bootstrap 5 untuk halaman publik dan Bootstrap 4 untuk panel yang menuntut markup berbeda. `sidebar.php` menentukan menu berdasarkan peran di sesi sehingga pengelola mendapat menu Venues, Categories, dan Bookings sedangkan member hanya mendapat My bookings dan Browse venues. `admin_navbar.php` berisi topbar dengan nama pengguna dan tombol keluar di dropdown.

### app/Views/home, venues, pages, auth, welcome

Semua view di folder ini membentuk halaman publik yang dapat diakses pengunjung tanpa login. `home/index` menampilkan panel pengantar, statistik dalam gaya angka besar, pill kategori, dan kartu enam lapangan terbaru. `venues/index` memuat form pencarian dengan parameter query yang dipertahankan pada pagination, dan `venues/show` menampilkan spesifikasi dalam tabel dua kolom beserta rekomendasi lapangan sekategori. `pages/about` dan `pages/contact` menjelaskan aplikasi serta menyediakan form kontak bervalidasi. `auth/login` adalah halaman masuk terpusat lengkap dengan catatan akun demo. `welcome/index` merender informasi runtime dan struktur folder menjadi dua kartu.

### app/Views/admin

`dashboard.php` merender empat kartu statistik, dua canvas Chart.js dengan data dari `json_encode`, dan tabel lima pengajuan terbaru. `venues/index.php` menyediakan pencarian, filter kategori, dan baris aksi Edit serta Delete yang dikirim lewat form POST ber-CSRF dengan dialog konfirmasi. `venues/form.php` dipakai bersama untuk tambah dan ubah dengan label foto yang menyesuaikan kewajibannya. `categories/index.php` menampilkan jumlah lapangan per kategori dan menonaktifkan tombol delete untuk kategori yang masih terisi. `bookings/index.php` menyediakan tab filter status beserta jumlahnya dan tombol Approve, Reject, atau Complete sesuai `TRANSITIONS`.

### app/Views/member

`dashboard.php` menampilkan statistik booking milik penyewa, tabel booking aktif, dan daftar lapangan populer dengan harga. `bookings/index.php` menyediakan filter status berupa tombol, kolom total harga per booking yang dihitung dari tarif dikali durasi, serta tombol Cancel yang hanya muncul untuk status pending. `bookings/form.php` menampung input tanggal dengan `min` hari ini, jam mulai bertipe time, dan durasi dengan batas atas dari `maxDurationHours`.

### app/Views/errors

`notfound.php` dipakai oleh `set404Override` sehingga URL tak dikenal menampilkan halaman 404 bergaya aplikasi alih-alih halaman bawaan framework. `forbidden.php` dirender oleh `RoleFilter` untuk respons 403 dan menampilkan peran yang diizinkan, dengan `helper('app_helper')` dimuat di baris pertama karena dieksekusi sebelum controller.

### public/assets/css

`app.css` memuat variabel warna untuk seluruh palet, gaya navigasi publik, panel pengantar berwarna hijau tua, kartu dengan garis bukan bayangan tebal, angka statistik dengan garis atas, pill kategori, tabel dengan header kapital kecil, serta kelas tombol `btn-accent` dan `btn-ghost`. `admin.css` menimpa SB Admin 2 dengan sidebar biru gelap, item aktif bergaris kiri hijau zaitun, kartu statistik bergaya label kecil dan angka besar, tabel dengan header tipografis, dan aturan cetak yang menyembunyikan navigasi saat halaman dicetak.

### public/uploads/venues

Folder ini menjadi tempat penyimpanan foto lapangan yang diunggah pengelola melalui form CRUD di panel admin. Nama berkas dihasilkan `getRandomName()` sehingga tidak bentrok dan tidak mudah ditebak. Folder ini satu-satunya tempat berkas unggahan karena berada di dalam `public` yang dapat diakses browser.

### writable/gocourt.sqlite

Berkas database SQLite yang dibuat `spark db:create` lalu diisi struktur oleh `spark migrate` dan data oleh `spark db:seed InitialSeeder`. Seluruh tabel dan data contoh tersimpan di satu berkas ini sehingga aplikasi dapat dipindah atau dicadangkan dengan menyalin satu berkas, tanpa perlu server database terpisah.

### jalankan-server.bat

Berkas ini adalah skrip batch untuk menjalankan aplikasi di Windows tanpa perlu mengetik perintah secara manual di terminal. `cd /d "%~dp0"` memindahkan direktori kerja ke lokasi berkas ini, lalu `php83\php.exe spark serve --port 8080` menyalakan web server bawaan PHP pada port 8080 memakai PHP 8.3 portabel yang tersimpan di folder `php83`.

## Bukti

![Bukti 1](images/1.png)

![Bukti 2](images/2.png)

![Bukti 3](images/3.png)

![Bukti 4](images/4.png)

![Bukti 5](images/5.png)

![Bukti 6](images/6.png)

![Bukti 7](images/7.png)

![Bukti 8](images/8.png)

![Bukti 9](images/9.png)

![Bukti 10](images/10.png)
