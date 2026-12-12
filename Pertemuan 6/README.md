# Hands-on Pertemuan 5

Aplikasi WPF StudentManager dengan MVVM dan SQL Server

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NRP** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

## Penjelasan

StudentManager adalah aplikasi manajemen data mahasiswa berbasis WPF di atas .NET 8 yang menerapkan pola MVVM. Seluruh data tersimpan di database SQL Server, dan setiap query dijalankan oleh `StudentRepository` memakai ADO.NET. Pengguna bisa menambah mahasiswa baru dengan NIM, Nama, Jurusan, Jenis Kelamin, dan Email, mengubah atau menghapus data, mencari dengan kata kunci, serta melihat ringkasan statistiknya.

## Fitur

| Halaman | Fitur |
| --- | --- |
| Dashboard | Lima kartu statistik yang mencakup total, jurusan, dan gender, grafik batang per jurusan, serta daftar lima mahasiswa terbaru |
| Data Mahasiswa | Tambah dan ubah data dengan validasi tiap input, hapus dengan dialog konfirmasi, pencarian yang menyaring daftar langsung saat mengetik serta tombol Cari yang mencari ke database |
| Navigasi | Sidebar untuk berpindah halaman, statistik dashboard ikut berubah setiap kali data di halaman Data Mahasiswa disimpan atau dihapus |

## Struktur Folder

```
StudentManager/
├── StudentManager.csproj
├── App.xaml
├── App.xaml.cs
├── MainWindow.xaml
├── MainWindow.xaml.cs
├── Models/
│   └── Student.cs
├── ViewModels/
│   ├── ViewModelBase.cs
│   ├── RelayCommand.cs
│   ├── MainViewModel.cs
│   ├── DashboardViewModel.cs
│   └── StudentViewModel.cs
├── Views/
│   ├── DashboardView.xaml
│   ├── DashboardView.xaml.cs
│   ├── MahasiswaView.xaml
│   └── MahasiswaView.xaml.cs
├── Converters/
│   ├── NotEmptyToVisibilityConverter.cs
│   └── PercentToGridLengthConverter.cs
├── Styles/
│   └── Theme.xaml
├── Data/
│   └── StudentRepository.cs
└── Database/
    └── StudentDB.sql
```

## Penjelasan Tiap File

### StudentManager.csproj

File project dengan `TargetFramework` net8.0-windows dan `UseWPF`, serta implicit usings yang sengaja dimatikan supaya asal setiap class mudah dilacak. Bagian yang baru dibanding Pertemuan 4 adalah package `Microsoft.Data.SqlClient` yang menjadi provider koneksi ke SQL Server.

### App.xaml dan App.xaml.cs

`StartupUri` menunjuk `MainWindow.xaml`, sementara `Application.Resources` menggabungkan `Theme.xaml` dan dua `DataTemplate` yang memasangkan ViewModel dengan View-nya. Berkat itu, `MainWindow` cukup satu `ContentControl` untuk berganti halaman, dan code-behind aplikasinya dibiarkan kosong.

### MainWindow.xaml dan MainWindow.xaml.cs

Kerangka aplikasi dengan sidebar gelap berisi logo, menu navigasi, dan profil di sebelah kiri, serta `ContentControl` penampil halaman aktif di sebelah kanan. Code-behind-nya hanya membuat `MainViewModel` dan mengaturnya sebagai `DataContext`.

### Theme.xaml

Tema yang diteruskan dari SIAkad Pertemuan 4, berisi palet brush, style kartu, input membulat, tombol, menu sidebar, sampai baris daftar. Style `PasswordBox` dan `DatePicker` sengaja tidak dibawa karena fiturnya tidak dipakai di aplikasi ini.

### NotEmptyToVisibilityConverter.cs dan PercentToGridLengthConverter.cs

Dua converter lanjutan Pertemuan 4. Yang pertama menyembunyikan kartu pesan error dan sukses saat teksnya kosong, yang kedua mengubah angka persen menjadi `GridLength` bertipe star supaya lebar batang grafik ikut menyesuaikan lebar kartu.

### Student.cs

Wadah data murni berisi `Id`, `NIM`, `Nama`, `Jurusan`, `Gender`, dan `Email`, ditambah properti `Inisial` untuk avatar. Nilai `Id` yang masih 0 menjadi penanda data belum tersimpan, sehingga ViewModel tahu harus `Insert` atau `Update`.

### StudentRepository.cs

Satu-satunya class yang mengetahui SQL. Method `GetAll`, `Search`, `Insert`, `Update`, dan `Delete` dieksekusi lewat `SqlConnection` dan `SqlCommand`, dengan nilai pengguna diikat lewat `AddWithValue` supaya query tidak bisa dimanipulasi. Pencarian memakai klausa `LIKE`, dan mapping baris hasil query ke objek `Student` dipusatkan di method `BacaDariReader`.

### ViewModelBase.cs

Class dasar seluruh ViewModel yang mengimplementasikan `INotifyPropertyChanged` dan menyediakan `SetProperty` untuk memberi notifikasi hanya saat nilai benar-benar berubah.

### RelayCommand.cs

Implementasi `ICommand` yang membungkus method di ViewModel menjadi properti `Command` di XAML. Parameter `canExecute` dipakai untuk menonaktifkan tombol Edit dan Hapus selama belum ada baris terpilih.

### MainViewModel.cs

Memegang `DashboardViewModel` dan `StudentViewModel` sekaligus dan mengganti `CurrentViewModel` ketika menu sidebar dipilih. Dashboard juga menerima koleksi `Students` milik halaman data, sehingga statistiknya ikut berubah setiap ada data yang disimpan atau dihapus.

### DashboardViewModel.cs

Menghitung lima angka statistik, data grafik per jurusan, dan lima mahasiswa terbaru. Semuanya dihitung ulang lewat event `CollectionChanged` sehingga dashboard selalu menampilkan angka termutakhir.

### StudentViewModel.cs

ViewModel utama halaman Data Mahasiswa yang menyimpan koleksi `Students` beserta `StudentsView`, baris terpilih `Selected`, data form `SelectedStudent`, `SearchText`, statistik, serta command `Save`, `Delete`, `Reset`, `Search`, dan `Edit`. Method `Simpan` memvalidasi input lalu memilih `Insert` atau `Update` berdasarkan `Id`, dan seluruh panggilan ke repository dilindungi penanganan error supaya database yang mati hanya menampilkan pesan.

### DashboardView.xaml dan MahasiswaView.xaml

Dashboard menampilkan lima kartu statistik, grafik per jurusan, dan daftar mahasiswa terbaru, sedangkan halaman Data Mahasiswa menampilkan form di kiri serta pencarian, daftar dengan avatar, dan tombol Edit dan Hapus di kanan. Kedua code-behind-nya hanya berisi `InitializeComponent`.

### StudentDB.sql

Script yang membuat database `StudentDB` dan tabel `Students` dengan `Id` yang nilainya bertambah otomatis. Empat baris data contoh ikut disisipkan supaya aplikasi langsung terisi saat pertama kali dijalankan.

## Bukti

![Bukti 1](images/1.png)

![Bukti 2](images/2.png)

![Bukti 3](images/3.png)
