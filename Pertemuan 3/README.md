# Hand-on Pertemuan 3

Membuat Aplikasi Kalkulator dengan Windows Forms

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NRP** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

## Penjelasan

Aplikasi ini adalah kalkulator sederhana berbasis GUI yang dibuat memakai Windows Forms di atas .NET 8. Kalkulator bisa melakukan operasi aritmatika dasar secara berantai, punya beberapa fungsi tambahan, dan mendukung input dari keyboard.

### Struktur Folder

```
Kalkulator/
├── Kalkulator.csproj
├── Program.cs
├── Form1.cs
└── Form1.Designer.cs
```

### Kalkulator.csproj

File konfigurasi project. Isinya menentukan bahwa hasil build berupa aplikasi window melalui `OutputType` bernilai `WinExe`, aplikasi menargetkan .NET 8 khusus Windows melalui `TargetFramework` bernilai `net8.0-windows`, dan Windows Forms diaktifkan melalui `UseWindowsForms`.

### Program.cs

Entry point dari program. Fungsi `Main` memanggil `ApplicationConfiguration.Initialize()` untuk menyiapkan konfigurasi dasar aplikasi, lalu `Application.Run(new Form1())` membuka form utama dan menjaga aplikasi tetap berjalan sampai window ditutup.

### Form1.Designer.cs

Bagian UI dari aplikasi. Semua komponen visual dideklarasikan di sini dan dibangun saat form pertama kali dibuat. Tema yang dipakai dark mode dengan ukuran form 340x520.

- **`InitializeComponent()`** membangun seluruh tampilan, mulai dari warna form, label layar, sampai grid tombol berukuran 4 kolom dan 6 baris.
- **`Style()`** adalah local function yang mengatur warna background, warna teks, dan bentuk flat pada setiap tombol, termasuk efek hover saat kursor menyentuh tombol.
- **`Make()`** adalah local function yang membuat tombol, mendaftarkan event handler, lalu menaruhnya pada kolom dan baris tertentu di grid.
- **`Dispose()`** melepaskan resource yang dipakai form saat aplikasi ditutup.

### Form1.cs

Bagian logic dari aplikasi. Setiap tombol di layar terhubung ke salah satu fungsi di file ini melalui event handler.

State kalkulator disimpan dalam tiga variabel berikut.

| Variabel | Tipe | Fungsi |
|----------|------|--------|
| `accumulator` | `double?` | Menyimpan angka kiri. Nilai `null` berarti belum ada operasi yang berjalan |
| `pendingOperator` | `string?` | Operator yang sedang menunggu angka berikutnya |
| `freshInput` | `bool` | Bernilai `true` saat angka berikutnya yang diketik harus mengganti isi display |

Ada beberapa fungsi bantu yang bekerja di balik layar.

- **`CurrentValue()`** membaca angka yang sedang tampil di display lalu mem-parsing-nya menjadi `double`.
- **`Format()`** mengubah `double` menjadi string yang rapi tanpa trailing zero. Hasil yang infinite atau bukan angka akan ditampilkan sebagai teks `Tidak terdefinisi`.
- **`Compute()`** menerima dua angka dan satu operator lalu mengembalikan hasilnya. Pembagian dengan nol menghasilkan `NaN` supaya aplikasi tidak crash.
- **`EvaluatePending()`** menghitung operasi yang sedang tertunda bila ada, kemudian menyimpannya ke `accumulator`. Fungsi inilah yang membuat chained operation bisa berjalan, misalnya `2 + 3 + 4 =` menghasilkan `9`.
- **`Reset()`** mengembalikan semua state ke kondisi default dan mengosongkan layar.

Event handler untuk tombol angka dan operator.

- **`Number_Click()`** dipakai bersama oleh semua tombol 0 sampai 9. Digit akan mengganti isi display jika display masih nol atau baru selesai dihitung. Jika tidak, digit ditambahkan di belakang.
- **`Decimal_Click()`** menambahkan titik desimal dan mencegah titik ditulis dua kali.
- **`Operator_Click()`** menyimpan operator yang ditekan. Jika sudah ada operasi tertunda, operasi itu dihitung lebih dulu. Menekan operator dua kali berturut-turut hanya mengganti operator lama.
- **`Equals_Click()`** menghitung hasil akhir, menampilkan ekspresi lengkap pada label riwayat, dan menyiapkan hasilnya agar bisa dipakai lagi untuk operasi berikutnya.

Event handler untuk tombol fungsi.

- **`ClearEntry_Click()`** hanya menghapus angka yang sedang diketik.
- **`Clear_Click()`** menghapus semuanya dengan memanggil `Reset()`.
- **`Backspace_Click()`** menghapus satu karakter terakhir di display.
- **`Negate_Click()`** mengubah tanda angka dari positif ke negatif atau sebaliknya.
- **`Percent_Click()`** mengubah angka di display menjadi persen. Untuk penjumlahan dan pengurangan, persen dihitung dari angka kiri sehingga `200 + 10%` dibaca sebagai `200 + 20`.
- **`Square_Click()`** mengkuadratkan angka di display.
- **`SquareRoot_Click()`** menghitung akar kuadrat. Angka negatif akan menghasilkan teks `Tidak terdefinisi`.

Event handler untuk keyboard.

- **`Form1_KeyPress()`** menangkap keypress dari keyboard, lalu meneruskannya ke tombol di layar yang sesuai lewat `PerformClick()`. Ini berfungsi karena form diatur dengan `KeyPreview` bernilai `true`.

### Keyboard Support

| Tombol | Fungsi |
|--------|--------|
| `0` sampai `9` | Angka |
| `.` atau `,` | Titik desimal |
| `+ - * /` | Operator |
| `Enter` atau `=` | Sama dengan |
| `Backspace` | Hapus satu karakter |
| `Esc` | Hapus semua |
| `%` | Persen |

## Cara Menjalankan

```bash
cd Kalkulator
dotnet run
```

## Hasil Build

![Bukti](image/bukti.png)
