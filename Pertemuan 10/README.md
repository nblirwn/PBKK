# Hands-on Pertemuan 10

Aplikasi web toko online ShopEase dengan CodeIgniter 4

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NRP** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

## Penjelasan

ShopEase adalah landing page toko online yang dibangun di atas CodeIgniter 4 sesuai studi kasus MVC dan Routing. Tugas ini memodifikasi tiga bagian framework sekaligus. Routing didefinisikan ulang di `Routes.php` dengan nama rute agar semua tautan di view memakai `url_to` dan cukup diubah di satu tempat. Data kategori dan produk disimpan di class `Catalog` sebagai pengganti model, mengikuti struktur tabel `categories` dan `products` pada PRD bagian 11. Controller mengolah data tersebut menjadi halaman landing page, katalog dengan pencarian, filter, pengurutan, dan pagination, halaman detail produk, serta halaman login dan register.

## Fitur

| Halaman | Fitur |
| --- | --- |
| Landing Page | Banner dengan kolom pencarian, empat keunggulan layanan, enam kategori beserta jumlah produknya, produk unggulan, empat langkah cara belanja, produk terbaru dengan label stok menipis, ajakan mendaftar, dan footer |
| Katalog | Pencarian berdasarkan nama, filter kategori, pengurutan terbaru, harga termurah, harga tertinggi, dan nama A sampai Z, serta pagination delapan produk per halaman |
| Detail Produk | Nama, harga, stok, jumlah terjual, deskripsi, tombol keranjang, dan produk serupa dari kategori yang sama |
| Kategori | URL ringkas `category/{slug}` yang mengarah ke katalog yang sudah terfilter |
| Autentikasi | Form login dan registrasi, proses autentikasi menyusul di milestone berikutnya |

## Struktur Folder

```
shopease/
├── spark
├── public/
│   └── index.php
├── app/
│   ├── Config/
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── Home.php
│   │   ├── Product.php
│   │   └── Auth.php
│   ├── Libraries/
│   │   └── Catalog.php
│   └── Views/
│       ├── layouts/
│       │   └── main.php
│       ├── partials/
│       │   ├── navbar.php
│       │   └── footer.php
│       ├── frontend/
│       │   ├── home.php
│       │   └── products/
│       │       ├── index.php
│       │       ├── show.php
│       │       └── _card.php
│       └── auth/
│           ├── login.php
│           └── register.php
└── writable/
```

## Penjelasan Tiap File

### Routes.php

Seluruh peta URL halaman aplikasi didefinisikan dan dinamai di file ini agar rutenya bisa dipanggil dari view. Ada enam rute bernama di sini, yaitu `home`, `catalog`, `product.detail`, `category`, `auth.login`, dan `auth.register`. Karena view memanggil rute lewat `url_to`, perubahan URL tidak perlu menyentuh view sama sekali. Method `set404Override` mengganti halaman 404 bawaan dengan pesan dalam bahasa Indonesia.

### BaseController.php

Sebagai dasar semua controller, class ini mewarisi `CodeIgniter\Controller` sehingga ketiga controller aplikasi yang dibuat bisa memakai fitur bawaan framework langsung. Ketiga controller aplikasi mewarisinya sehingga otomatis mendapat akses ke service `request`, `response`, dan `logger` melalui method `initController`. Properti `$helpers` diisi `form` supaya helper yang dipakai di view tersedia untuk semua controller tanpa perlu dipanggil ulang di tiap class.

### Home.php

Beranda aplikasi dibangun oleh file ini lewat method `index` yang menjadi satu-satunya handler di classnya. Ia mengambil semua produk aktif dari `Catalog`, memisahkan yang berstatus featured, mengambil delapan produk terbaru, lalu mengirim semuanya ke `frontend/home.php` bersama daftar kategori dan jumlah produk per kategori.

### Product.php

Logika katalog, detail produk, dan kategori semuanya disimpan di class ini yang dikelola oleh tiga method berbeda. Method `index` menangani katalog, dimulai dari membaca parameter `q`, `category`, `sort`, dan `page` dari query string, menyaring produk sesuai kategori dan kata kunci, mengurutkan hasil dengan `match` berdasarkan pilihan pengguna, lalu memotong array untuk pagination. Method `show` mencari produk berdasarkan slug dan melempar `PageNotFoundException` ketika produk tidak ada, sehingga produk nonaktif otomatis menghasilkan 404 sesuai aturan BR-002 pada PRD. Method `category` memvalidasi slug lalu me-redirect ke URL katalog yang sudah membawa parameter kategori.

### Auth.php

Dua halaman autentikasi toko, yaitu login dan register, ditangani oleh file ini tanpa logika tambahan apa pun. Method `login` dan `register` masing-masing hanya menampilkan view karena proses autentikasi belum termasuk lingkup tugas ini dan dijadwalkan pada milestone M2. Form di kedua halaman sudah menyimpan nama rute sehingga ketika method POST ditambahkan, view tidak perlu berubah sama sekali.

### Catalog.php

Sumber data kategori dan produk dalam bentuk PHP array, mengikuti kolom tabel `categories` dan `products` pada PRD bagian 11. Method yang disediakan antara lain `categories`, `category`, `products`, `product`, `productsInCategory`, `categoryCounts`, dan `rupiah`. Method `products` menyaring sendiri produk nonaktif sehingga tidak ada halaman yang bisa menampilkannya. Class ini sengaja dibuat sebagai satu titik sumber data, sehingga pada milestone berikutnya cukup diganti dengan model dan database tanpa menyentuh controller maupun view.

### main.php

Peran file ini sebagai kerangka tampilan membuatnya dipakai semua halaman lewat pemanggilan `$this->extend` di baris pertama. Bagian `head` memuat Bootstrap 5 dan Bootstrap Icons dari CDN beserta beberapa custom style seperti warna primer ShopEase dan efek hover kartu produk. Di dalamnya terdapat include navbar dan footer serta `renderSection` untuk konten tiap halaman.

### navbar.php

Navigasi atas dengan logo, menu Beranda dan Katalog, dropdown Kategori yang berisi enam kategori dari `Catalog`, form pencarian yang mengirim parameter `q` ke katalog, serta tombol Masuk dan Daftar. Semua tautan dibangun dengan `url_to`.

### footer.php

Footer empat kolom berisi deskripsi toko, tautan kategori untuk belanja, tautan akun, dan kontak, ditutup baris hak cipta dengan tahun yang diambil dinamis dari `date`.

### home.php

Pengunjung yang pertama kali membuka situs akan dihadapkan pada tampilan yang dibangun oleh view ini, yaitu landing page toko. Bagian banner menampilkan judul, form pencarian, dan kartu produk featured. Setelahnya ada empat keunggulan layanan, grid kategori dengan jumlah produk dari `categoryCounts`, produk unggulan, empat langkah cara belanja, delapan produk terbaru, dan panel ajakan mendaftar dengan voucher 15 persen.

### _card.php

Partial kartu produk ini dipakai bersama oleh tiga halaman sekaligus, yaitu landing page, katalog, dan halaman detail. Kartunya menampilkan gambar placeholder, badge kategori, badge `Sisa n` ketika stok kurang dari sepuluh, nama produk, harga dalam format Rupiah dari method `rupiah`, dan jumlah terjual.

### products/index.php

Layout dua kolom dengan panel filter di kiri dan daftar produk di kanan menjadi isi utama view ini. Panel filter di kiri mengirim `q`, `category`, dan `sort` lewat method GET, sedangkan daftar produk di kanan memakai partial `_card`. Ketika hasil pencarian kosong muncul pesan khusus, dan ketika hasil lebih dari satu halaman muncul pagination yang mempertahankan semua filter aktif lewat `http_build_query`.

### products/show.php

Satu produk ditampilkan penuh di halaman ini, lengkap dengan breadcrumb dari beranda sampai nama produknya. Di sebelah kiri gambar besar, di kanan nama, harga, stok, jumlah terjual, deskripsi, dan dua tombol aksi. Bagian bawah menampilkan produk serupa yang berasal dari kategori yang sama.

### login.php dan register.php

Kedua file ini sama-sama menampilkan satu kartu form di tengah halaman untuk kebutuhan autentikasi pengguna. Form login meminta email dan password, sedangkan form registrasi meminta nama lengkap, email, password minimal delapan karakter, dan konfirmasinya. Keduanya saling bertaut dengan `url_to`.

## Cara Menjalankan

```
cd shopease
composer install --no-dev
php spark serve --port 8084
```

## Bukti

![Bukti 1](images/1.png)

![Bukti 2](images/2.png)

![Bukti 3](images/3.png)

![Bukti 4](images/4.png)
