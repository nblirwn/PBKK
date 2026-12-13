# Hands-on Pertemuan 12

Aplikasi web toko online ShopEase dengan CodeIgniter 4 dan MySQL

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NRP** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

## Penjelasan

Pengembangan dari tugas pertemuan 11 yang berisi landing page dan katalog toko dengan melengkapi fitur CRUD atau Create, Read, Update, Delete pada aplikasi toko online ShopEase yang dibangun dengan CodeIgniter 4 dan MySQL. CRUD mencakup kategori, produk beserta unggah foto, stok, alamat pengiriman milik customer, dan pesanan. Alur belanja dari pertemuan 11 tetap berjalan utuh, yaitu keranjang, checkout, pembayaran dengan unggah bukti transfer, verifikasi admin, pengiriman oleh operator, sampai konfirmasi pesanan diterima. Aplikasi memiliki tiga role, yaitu customer, operator, dan admin, dan seluruh logika transaksi dipusatkan di class `OrderService` agar konsisten dan berjalan di dalam transaksi database.

## Ringkasan CRUD

| Entitas | Create | Read | Update | Delete | Role |
| --- | --- | --- | --- | --- | --- |
| Kategori | `POST /admin/categories` | `GET /admin/categories` | `POST /admin/categories/{id}/update` | `POST /admin/categories/{id}/delete`, ditolak jika masih ada produk | Admin |
| Produk | `POST /admin/products` dengan unggah foto | `GET /admin/products` | `POST /admin/products/{id}/update` | `POST /admin/products/{id}/delete`, dinonaktifkan jika sudah pernah dipesan | Admin |
| Stok | - | `GET /admin/stock` | `POST /admin/stock` | - | Admin, Operator |
| Alamat | `POST /account/addresses` | `GET /account/addresses` | `POST /account/addresses/{id}/update` | `POST /account/addresses/{id}/delete` | Customer |
| Pesanan | `POST /checkout` | `GET /orders`, `GET /admin/orders` | status lewat aksi bayar/kirim/selesai/batal | tidak ada hapus fisik | Customer, Admin, Operator |

## Fitur

| Halaman | Fitur |
| --- | --- |
| Autentikasi | Registrasi dengan validasi password minimal 8 karakter berisi huruf dan angka, login dengan pesan kesalahan yang sama untuk email tak terdaftar maupun password salah, pembatasan percobaan login, dan logout |
| Landing Page | Banner, empat keunggulan layanan, kategori dengan jumlah produk, produk unggulan, produk terlaris, produk terbaru, dan ajakan mendaftar |
| Katalog | Pencarian, filter kategori, pengurutan terbaru/termurah/termahal/nama, dan pagination delapan produk per halaman |
| Detail Produk | Harga, stok, jumlah terjual, deskripsi, tombol tambah keranjang dengan input jumlah, dan tombol beli sekarang yang mengarah langsung ke checkout, sedangkan tamu diarahkan untuk login dahulu |
| Keranjang | Menambah, mengubah jumlah dengan validasi stok di backend, dan menghapus item |
| Alamat | CRUD lengkap alamat pengiriman milik customer berupa tambah, lihat, ubah dengan form terisi data lama, dan hapus |
| Checkout | Pilih alamat tersimpan, ringkasan pesanan dengan ongkos kirim, dan tombol nonaktif ketika stok kurang |
| Pesanan | Riwayat, detail dengan item, pembayaran, pengiriman, dan riwayat status, serta batalkan pesanan yang belum dibayar dan konfirmasi pesanan diterima |
| Pembayaran | Unggah bukti transfer PNG/JPG maksimal 2 MB dengan validasi tipe MIME asli, dan bukti tersimpan dengan nama acak di luar folder `public` |
| Dashboard Admin/Operator | Statistik penjualan, distribusi status pesanan, produk terlaris, dan pesanan terbaru |
| Kelola Katalog Admin | CRUD kategori dan produk beserta upload foto, dengan kategori berisi produk tidak bisa dihapus dan produk yang pernah dipesan hanya dinonaktifkan |
| Verifikasi Pembayaran Admin | Setujui atau tolak bukti pembayaran dengan alasan, dan pesanan kembali menunggu pembayaran ketika ditolak |
| Pengiriman Operator | Antrean pesanan yang sudah dibayar, isi kurir dan nomor resi, daftar paket yang sedang dikirim |
| Stok Operator | Perbarui stok per produk dengan penanda stok habis dan stok menipis |
| Pelanggan Admin | Daftar pelanggan dengan jumlah pesanan dan total belanja, detail akun, alamat, dan riwayatnya |
| Laporan Admin | Rekap penjualan per hari dalam rentang tanggal dan status tertentu, serta ekspor CSV yang dilindungi dari formula injection |

## Struktur Folder

```
shopease/
├── spark
├── public/
│   └── index.php
├── app/
│   ├── Config/
│   │   ├── Routes.php
│   │   └── Filters.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── Home.php
│   │   ├── Product.php
│   │   ├── Auth.php
│   │   ├── Cart.php
│   │   ├── Address.php
│   │   ├── Checkout.php
│   │   ├── Order.php
│   │   ├── Payment.php
│   │   └── Admin/
│   │       ├── Dashboard.php
│   │       ├── Category.php
│   │       ├── Product.php
│   │       ├── Stock.php
│   │       ├── Customer.php
│   │       ├── Order.php
│   │       ├── Payment.php
│   │       ├── Shipment.php
│   │       └── Report.php
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   ├── Filters/
│   │   └── AuthFilter.php
│   ├── Helpers/
│   │   └── shopease_helper.php
│   ├── Libraries/
│   │   ├── OrderService.php
│   │   ├── FileUploader.php
│   │   └── OrderException.php
│   ├── Models/
│   └── Views/
│       ├── layouts/
│       ├── partials/
│       ├── auth/
│       ├── frontend/
│       ├── admin/
│       └── errors/
├── database/
│   └── db_shopease.sql
└── writable/
    └── uploads/
        ├── payments/
        └── products/
```

## Penjelasan Tiap File

### Routes.php

File ini berisi peta URL seluruh aplikasi, di mana grup `account` dilindungi filter `auth` untuk halaman keranjang, alamat termasuk route baru `addresses/(:num)/edit` dan `addresses/(:num)/update` untuk fitur ubah alamat, checkout, pesanan, dan pembayaran. Grup `admin` pertama dilindungi `auth:admin,operator` untuk pesanan, pengiriman, dan stok, sedangkan grup `admin` kedua dilindungi `auth:admin` saja untuk verifikasi pembayaran, kelola kategori dan produk, pelanggan, dan laporan. Halaman 404 bawaan diganti dengan halaman berbahasa Indonesia.

### Filters.php

File ini mengatur filter global dengan mendaftarkan alias `auth` ke `AuthFilter`, mengaktifkan `csrf` global pada `$globals` sehingga semua permintaan POST tanpa token ditolak, serta menambahkan `secureheaders` setelah setiap respons.

### AuthFilter.php

`AuthFilter` adalah filter otorisasi berbasis role yang mengarahkan pengguna yang belum login ke halaman login dengan menyimpan tujuan aslinya di session, lalu memeriksa ulang role ke database pada setiap request ketika ada batasan role, sehingga perubahan role langsung berlaku tanpa menunggu logout.

### shopease_helper.php

Helper berisi `rupiah` untuk format mata uang, `order_badge` dan `order_label` untuk badge Bootstrap status pesanan, `payment_badge` dan `payment_label` untuk status pembayaran, serta `field_error` untuk pesan validasi.

### Migrations

Sepuluh file migrasi membuat seluruh tabel dengan foreign key, di mana tabel `products` punya kolom `status` dan `featured`, `orders` menyimpan snapshot alamat dan dua status terpisah untuk pesanan dan pembayaran, `order_items` menyimpan nama dan harga produk saat transaksi, `order_status_logs` mencatat setiap perubahan status beserta pelakunya, dan `payments` mencatat bukti, status, pemberi verifikasi, dan waktunya.

### OrderService.php

Class `OrderService` memusatkan logika transaksi pesanan, dengan method `createOrder` yang mengurangi stok dengan `UPDATE ... WHERE stock >= qty` di dalam transaksi database, menyimpan snapshot nama, harga, dan alamat, lalu mengosongkan keranjang, serta method lain untuk unggah bukti, setujui atau tolak pembayaran, pengiriman, penyelesaian, dan pembatalan dengan pengembalian stok. Setiap perubahan status divalidasi lewat `OrderModel::TRANSITIONS`, dan kegagalan melempar `OrderException` yang ditampilkan sebagai pesan di halaman.

### FileUploader.php

Class ini menangani unggahan file dengan batas ukuran 2 MB, pemeriksaan tipe MIME asli dan bukan hanya ekstensi sehingga skrip PHP yang menyamar sebagai PNG ditolak, serta penyimpanan dengan nama acak di `writable/uploads`.

### Auth.php

Registrasi menyimpan password sebagai hash bcrypt setelah lolos validasi minimal 8 karakter dengan kombinasi huruf dan angka. Login membandingkan hash dengan `password_verify`, membuat session baru dengan `regenerate` untuk mencegah session fixation, membatasi lima percobaan gagal per alamat IP sebagai bentuk throttling sederhana, dan mengarahkan admin serta operator ke dashboard sedangkan customer ke beranda. Pesan kesalahan untuk email yang tidak terdaftar dan password yang salah sengaja dibuat identik supaya tidak membocorkan email mana yang terdaftar, dan lokasi asal pengguna disimpan di session sehingga setelah login ia kembali ke halaman yang tadinya ingin dibuka.

### Address.php

Controller ini melengkapi CRUD alamat pengiriman milik customer. Method `index` menampilkan daftar alamat milik pengguna yang sedang login, `create` dan `store` menambahkan alamat baru, `edit` dan `update` mengubah alamat yang sudah ada, serta `delete` menghapusnya. Semua aksi memeriksa kepemilikan data sehingga alamat milik pengguna lain dianggap tidak ada dan menghasilkan 404 dan bukan 403 supaya keberadaan data tidak terbocorkan. Satu view `form.php` dipakai bersama untuk tambah dan ubah, di mana ketika menerima data alamat, judul, action form, dan nilai input terisi otomatis, sedangkan pesan kesalahan validasi tetap ditampilkan dari flashdata.

### Cart.php

Method `add` memeriksa keberadaan produk dan status aktifnya sebelum memanggil `addItem`, method `update` memvalidasi jumlah baru terhadap stok terkini setiap kali diubah, dan method `remove` menghapus item milik pengguna sendiri. Method `add` juga membaca field `buy_now`: ketika diisi, pengguna diarahkan langsung ke halaman checkout setelah item masuk keranjang, dan ketika kosong kembali ke halaman keranjang. Method `index` menyesuaikan jumlah item yang melebihi stok terbaru sejak item masuk keranjang, memberi peringatan kepada pengguna, dan menghitung subtotal, ongkos kirim tetap, serta total.

### Checkout.php

View `checkout/index.php` menampilkan ringkasan item beserta peringatan stok yang tidak mencukupi, dan tombol Buat Pesanan otomatis dinonaktifkan di halaman ketika ada masalah stok. Controller `Checkout` memvalidasi kepemilikan alamat yang dipilih di method `store`, menyusun teks alamat lengkap dengan penerima, telepon, kota, dan kode pos untuk dijadikan snapshot, lalu memanggil `OrderService::createOrder` dan mengarahkan pengguna ke halaman detail pesanan ketika berhasil.

### Order.php

Controller ini menangani riwayat dan detail pesanan milik customer dengan pemeriksaan kepemilikan di method `findOwned`: pesanan milik pengguna lain dianggap tidak ada dan menghasilkan 404, bukan pesan kesalahan yang membocorkan keberadaan pesanan tersebut. Method `cancel` hanya berlaku untuk pesanan yang belum dibayar dan mengembalikan stok lewat `OrderService::cancelOrder`, sedangkan method `confirm` hanya berlaku untuk pesanan yang sedang dikirim dan menandai pesanan sebagai selesai.

### Payment.php

Method `upload` memeriksa status pesanan yang menunggu pembayaran, memvalidasi unggahan lewat `FileUploader` dengan ukuran maksimal 2 MB serta ekstensi dan tipe MIME asli gambar, lalu meneruskan nama file ke `OrderService::uploadProof` yang mencatat pembayaran dan memajukan status pesanan. Method `proof` menyajikan isi file bukti dari lokasi privat `writable/uploads/payments`, di mana customer hanya bisa membuka bukti miliknya sendiri sedangkan admin bisa membuka semua bukti, dan akses di luar itu menghasilkan 404 karena file fisik tidak pernah terekspos dari folder `public`.

### Controllers Admin

Sembilan controller di folder ini menutup panel admin, yaitu `Dashboard` untuk statistik penjualan dan pesanan terbaru, `Category` dan `Product` untuk CRUD katalog dengan aturan khusus berupa kategori berisi produk yang tidak bisa dihapus serta produk yang pernah dipesan yang hanya dinonaktifkan, `Stock` untuk pembaruan stok per produk, `Order` untuk daftar dan detail pesanan beserta aksi batal, `Payment` untuk persetujuan dan penolakan pembayaran, `Shipment` untuk mengisi kurir dan resi pesanan yang sudah dibayar, `Customer` untuk rekap belanja per pelanggan, dan `Report` untuk rekap penjualan harian dengan ekspor CSV yang disanitasi awalan `=`, `+`, `-`, `@` untuk mencegah formula injection.

### Models

Aplikasi memiliki sepuluh model yang masing-masing memetakan satu tabel, dengan `ProductModel` yang menyediakan katalog berfilter dan berpagination serta `reduceStock` dan `restoreStock` yang ditulis dengan query builder langsung karena perubahan stok berupa ekspresi SQL `stock - 2` dengan syarat `stock >= qty`, `OrderModel` yang mendefinisikan `TRANSITIONS`, generator kode pesanan, dan rekap untuk dashboard dan laporan, serta `CartItemModel` yang memakai unique key `user_id` dan `product_id` sehingga produk yang sama yang ditambahkan lagi hanya menambah jumlahnya.

### Views

Layout `main.php` dipakai halaman toko dan `admin.php` dipakai panel admin dengan sidebar sesuai role. Navbar menampilkan dropdown kategori, form pencarian, ikon keranjang dengan badge, dan tombol masuk atau keluar sesuai status login. View pesanan menampilkan unggah bukti, alasan penolakan, kurir dan resi, tombol konfirmasi diterima, serta riwayat status dengan nama pelakunya. View admin memakai badge warna per status dan tombol aksi yang hanya muncul pada status yang relevan.

### db_shopease.sql

File `database/db_shopease.sql` berisi dump struktur dan data awal sebagai alternatif `spark migrate` dan `spark db:seed` untuk diimpor lewat phpMyAdmin.

## Cara Menjalankan

```
mysql -u root -e "CREATE DATABASE db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;"
cd shopease
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve --host 0.0.0.0 --port 8088
```

## Bukti

![Bukti 1 - Login customer melalui proxy Burp Suite: POST /login dengan email dan password terenkode form-urlencoded beserta token CSRF, respons 303 mengarahkan ke beranda](images/1.png)

![Bukti 2 - GET /account/addresses/new mengembalikan 200 berisi form tambah alamat, dan halaman ini dilindungi filter auth sehingga hanya bisa dibuka setelah login](images/2.png)

![Bukti 3 - CREATE dengan POST /account/addresses mengirim data alamat baru berupa label Rumah Orang Tua, penerima Nabil Irawan, dan kota Surabaya 60116 beserta token CSRF, respons 303 mengarahkan kembali ke daftar alamat](images/3.png)

![Bukti 4 - Form ubah alamat pada GET /account/addresses/6/edit dirender di Burp: seluruh field terisi data alamat yang tersimpan](images/4.png)

![Bukti 5 - UPDATE: POST /account/addresses/6/update mengirim perubahan alamat menjadi Kos Ukun Surabaya, Jl. Mojosari No. 48, respons 303 menandakan pembaruan berhasil](images/5.png)

![Bukti 6 - READ setelah update: halaman daftar alamat menampilkan pesan "Alamat diperbarui" dan kartu alamat berlabel Kos Ukun Surabaya dengan data yang sudah berubah](images/6.png)

![Bukti 7 - DELETE: POST /account/addresses/6/delete hanya mengirim token CSRF, respons 303 mengarahkan kembali ke daftar alamat setelah alamat dihapus](images/7.png)
