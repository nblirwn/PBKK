# Hand-on Pertemuan 4

Aplikasi WPF SIAkad

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NRP** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

## Penjelasan

SIAkad adalah singkatan dari Sistem Informasi Akademik. Aplikasi ini dibuat dengan WPF di atas .NET 8 dan terdiri dari tiga halaman, yaitu login, dashboard, dan data mahasiswa. Supaya kodenya rapi, saya menerapkan pola MVVM sehingga logika program dan tampilan tidak dicampur dalam satu tempat.

## Cara Menjalankan

```
dotnet run
```

Untuk masuk, gunakan username `admin` dan password `1234`.

## Fitur

| Halaman | Fitur |
| --- | --- |
| Login | Memeriksa username dan password. Tombol Enter juga bisa dipakai untuk masuk |
| Dashboard | Kartu statistik, grafik per program studi, dan daftar mahasiswa terbaru |
| Data Mahasiswa | Tambah, edit, hapus, dan cari mahasiswa dengan validasi setiap input |

## Struktur Folder

```
siakad/
├── StudentDashboardApp.csproj
├── App.xaml
├── App.xaml.cs
├── Styles/
│   └── Theme.xaml
├── Converters/
│   ├── NotEmptyToVisibilityConverter.cs
│   └── PercentToGridLengthConverter.cs
├── Models/
│   └── Student.cs
├── Services/
│   └── StudentStore.cs
├── ViewModels/
│   ├── ViewModelBase.cs
│   ├── RelayCommand.cs
│   ├── LoginViewModel.cs
│   ├── MainViewModel.cs
│   ├── DashboardViewModel.cs
│   └── MahasiswaViewModel.cs
└── Views/
    ├── LoginWindow.xaml
    ├── MainWindow.xaml
    ├── DashboardView.xaml
    └── MahasiswaView.xaml
```

## Penjelasan Tiap File

### StudentDashboardApp.csproj

Bagian yang penting di sini adalah `UseWPF` yang mengaktifkan WPF dan `TargetFramework` yang menentukan versi .NET. Implicit usings sengaja saya matikan supaya setiap namespace harus ditulis dengan jelas, sehingga asal setiap class lebih mudah dilihat.

### App.xaml dan App.xaml.cs

Bagian `StartupUri` menentukan window yang muncul pertama kali, yaitu `LoginWindow.xaml`. Di sini juga ada dua `DataTemplate` yang tugasnya memasangkan ViewModel dengan View-nya. `DashboardViewModel` dipasangkan dengan `DashboardView`, dan `MahasiswaViewModel` dipasangkan dengan `MahasiswaView`. Berkat pasangan ini, `MainWindow` cukup memiliki satu `ContentControl`. Halaman akan berganti sendiri mengikuti ViewModel yang sedang aktif.

### Styles/Theme.xaml

Isinya palet warna dalam bentuk brush, style teks, style kartu, style textbox dan passwordbox dengan sudut membulat, style tombol, sampai style menu sidebar dan baris pada list. Karena semua style berada di satu file, mengganti tema cukup dilakukan di satu tempat dan tampilan aplikasi tetap konsisten.

### Converters/NotEmptyToVisibilityConverter.cs

Converter yang mengubah string menjadi nilai visibility. Jika stringnya kosong maka elemennya disembunyikan, dan jika ada isinya maka elemennya ditampilkan. Converter ini dipakai supaya kotak pesan error dan pesan sukses hanya muncul saat memang ada pesannya.

### Converters/PercentToGridLengthConverter.cs

Converter yang mengubah angka persen menjadi `GridLength` bertipe star. Converter ini dipakai oleh grafik di dashboard. Dengan cara ini, lebar bar ikut menyesuaikan ukuran window dan tidak akan terpotong saat window diperkecil.

### Models/Student.cs

Propertinya antara lain `Nim`, `Nama`, `Prodi`, `JenisKelamin`, `TanggalLahir`, `Alamat`, dan `NoTelepon`. Ada dua properti yang nilainya dihitung otomatis. Properti `Umur` menghitung umur dari tanggal lahir, sedangkan properti `Inisial` mengambil huruf pertama dari dua kata nama untuk ditampilkan di avatar. Ada juga `DitambahkanPada` yang menyimpan waktu data dibuat. Properti ini dipakai dashboard untuk menampilkan mahasiswa terbaru.

### Services/StudentStore.cs

Class ini dibuat sebagai singleton, sehingga seluruh aplikasi memakai satu `ObservableCollection` yang sama. Dashboard dan halaman mahasiswa membaca dari tempat yang sama. Karena itu, data yang baru ditambahkan di satu halaman langsung muncul juga di halaman lain. Datanya disimpan di memori dan sudah saya isi dengan empat data contoh supaya dashboard tidak kosong. Pola `Lazy` dipakai agar instance hanya dibuat saat pertama kali dibutuhkan.

### ViewModels/ViewModelBase.cs

Class ini mengimplementasikan `INotifyPropertyChanged`. Method `OnPropertyChanged` memberi tahu UI bahwa ada properti yang berubah, sehingga tampilan ikut diperbarui. Method `SetProperty` memeriksa terlebih dahulu apakah nilainya benar-benar berubah sebelum menyimpan dan memberi notifikasi. Dengan begitu, UI tidak diperbarui saat tidak diperlukan.

### ViewModels/RelayCommand.cs

Implementasi `ICommand` yang membungkus sebuah method di ViewModel. Karena ada class ini, tombol di XAML tinggal dihubungkan lewat `Command` tanpa perlu event `Click` di code-behind. Ada juga parameter `canExecute` yang sifatnya opsional. Parameter ini bisa dipakai untuk menonaktifkan tombol selama aksinya belum boleh dilakukan.

### ViewModels/LoginViewModel.cs

Properti `Username` dan `Password` menampung input dari pengguna, sedangkan `ErrorMessage` menyimpan pesan jika login gagal. Method `Login` memeriksa apakah kedua kolom sudah diisi, lalu mencocokkannya dengan akun demo. Jika cocok, event `LoginSucceeded` dipicu dan `LoginWindow` akan membuka `MainWindow`. Perlu diketahui bahwa PasswordBox tidak bisa di-bind langsung. Jadi nilainya disalin terlebih dahulu dari code-behind ke properti `Password`.

### ViewModels/MainViewModel.cs

Class ini memegang dua halaman sekaligus, yaitu `DashboardViewModel` dan `MahasiswaViewModel`. Dengan begitu, keduanya tetap hidup selama aplikasi berjalan. Properti `IsDashboardSelected` dan `IsMahasiswaSelected` dihubungkan ke menu sidebar. Saat salah satu dipilih, `CurrentViewModel` akan diganti dan halaman pun berganti. Untuk keluar, `LogoutCommand` memicu event `LogoutRequested` yang membawa pengguna kembali ke halaman login.

### ViewModels/DashboardViewModel.cs

Method `UpdateStats` menghitung total mahasiswa, jumlah laki-laki, jumlah perempuan, rata-rata umur, statistik per program studi, dan lima data terbaru. Method ini dijalankan ulang setiap kali data mahasiswa berubah. Caranya adalah dengan berlangganan event `CollectionChanged` dari `StudentStore`. Di dalamnya ada juga class kecil bernama `ProdiStat` yang menampung satu baris data untuk grafik.

### ViewModels/MahasiswaViewModel.cs

- `SaringMahasiswa` menjadi filter daftar mahasiswa. Keyword akan dicocokkan dengan NIM, nama, atau program studi.
- `Simpan` memvalidasi semua input satu per satu, lalu menyimpan data baru atau memperbarui data yang sedang diedit.
- `MulaiEdit` memindahkan data yang dipilih ke dalam form dan mengaktifkan mode edit.
- `Hapus` menampilkan dialog konfirmasi terlebih dahulu sebelum data yang dipilih dihapus.
- `ResetForm` mengosongkan semua kolom dan mengembalikan form ke mode tambah.

Properti `IsLaki` dan `IsPerempuan` saling terhubung supaya hanya satu pilihan jenis kelamin yang aktif. Daftar mahasiswanya juga sudah diurutkan berdasarkan nama memakai `SortDescriptions`.

### Views/LoginWindow.xaml dan LoginWindow.xaml.cs

Tampilan halaman login. Bentuknya kartu di tengah window dengan latar gradasi. Code-behind-nya cukup pendek. Isinya menyalin isi PasswordBox ke ViewModel, menangani tombol Enter, dan membuka `MainWindow` saat login berhasil.

### Views/MainWindow.xaml dan MainWindow.xaml.cs

Kerangka aplikasi setelah login. Sisi kiri adalah sidebar berisi logo, menu navigasi, profil pengguna, dan tombol keluar. Sisi kanan adalah `ContentControl` yang menampilkan halaman sesuai `CurrentViewModel`. Code-behind-nya hanya membuat `MainViewModel` dan membuka kembali `LoginWindow` saat logout.

### Views/DashboardView.xaml

Tampilan dashboard. Empat kartu di bagian atas menampilkan angka statistik. Di bawahnya ada grafik per program studi yang dibuat dari `ItemsControl`, serta daftar lima mahasiswa terbaru.

### Views/MahasiswaView.xaml

Tampilan halaman data mahasiswa. Sisi kiri berisi form untuk tambah atau edit. Sisi kanan berisi kotak pencarian, daftar mahasiswa, dan tombol Edit serta Hapus. Kedua tombol tersebut tidak bisa diklik sampai pengguna memilih salah satu baris.

## Bukti

![Bukti 1](images/1.png)

![Bukti 2](images/2.png)

![Bukti 3](images/3.png)