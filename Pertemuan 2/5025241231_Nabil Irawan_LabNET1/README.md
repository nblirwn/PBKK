# Hand-on Pertemuan 2

NET dan CSharp

## Identitas

| | |
|-------|------------------|
| **Nama** | Nabil Irawan |
| **NIM** | 5025241231 |
| **Prodi** | Teknik Informatika |
| **Kelas** | Pemrograman Berbasis Kerangka Kerja - C |

---

## Penjelasan

### Struktur Folder

```
Hand-on/
└── BioMahasiswa/
    ├── BioMahasiswa.csproj
    ├── Program.cs
    ├── obj/
    └── bin/
```

### BioMahasiswa.csproj

File project berformat XML yang menyimpan konfigurasi build.

```xml
<Project Sdk="Microsoft.NET.Sdk">
  <PropertyGroup>
    <OutputType>Exe</OutputType>
    <TargetFramework>net10.0</TargetFramework>
    <ImplicitUsings>enable</ImplicitUsings>
    <Nullable>enable</Nullable>
  </PropertyGroup>
</Project>
```

- `OutputType` bernilai `Exe` artinya output project berupa program executable
- `TargetFramework` bernilai `net10.0` artinya aplikasi menargetkan framework .NET 10
- `ImplicitUsings` bernilai `enable` artinya using dasar seperti `System` otomatis disertakan sehingga tidak perlu ditulis manual
- `Nullable` bernilai `enable` artinya compiler memberi peringatan jika ada potensi nilai `null` sehingga membantu mencegah bug

### obj dan bin

- **obj** adalah folder artefak sementara proses build yang berisi file intermediate hasil kompilasi parsial
- **bin** adalah folder hasil build atau publish yang berisi binary aplikasi siap dijalankan

### Program.cs

Program terbagi menjadi tujuh bagian berikut.

#### Bagian 1 - Banner

```csharp
Console.WriteLine("╔═══════════════════════════════╗");
Console.WriteLine("║   PROGRAM BIODATA MAHASISWA   ║");
Console.WriteLine("╚═══════════════════════════════╝");
```

Menampilkan judul program menggunakan `Console.WriteLine()` yang mencetak teks ke konsol lalu berpindah baris.

#### Bagian 2 - Input biodata

```csharp
Console.Write("Nama     : ");
string nama = Console.ReadLine() ?? "";

Console.Write("NIM      : ");
string nim = Console.ReadLine() ?? "";

Console.Write("Prodi    : ");
string prodi = Console.ReadLine() ?? "";
```

- `Console.Write()` menampilkan teks tanpa berpindah baris sehingga kursor tetap berada di belakang prompt dan user bisa langsung mengetik di situ
- `Console.ReadLine()` membaca satu baris ketikan user sebagai `string`
- Operator `??` merupakan null-coalescing. `ReadLine()` bisa mengembalikan `null` misalnya saat input kosong sehingga hasilnya digabung dengan string kosong agar variabel selalu bertipe `string` dan aman dari `NullReferenceException`

#### Bagian 3 - Input semester

```csharp
Console.Write("Semester : ");
string semester = Console.ReadLine() ?? "";
```

Menambahkan satu input bernama `semester` dengan pola yang sama seperti input biodata.

#### Bagian 4 - Input IPK

```csharp
Console.Write("IPK      : ");
double ipk;
while (!double.TryParse(Console.ReadLine(), out ipk) || ipk < 0 || ipk > 4)
{
    Console.Write("  IPK tidak valid! Masukkan angka 0-4: ");
}
```

- Input user selalu bertipe `string` sedangkan IPK perlu diperlakukan sebagai angka sehingga harus dikonversi ke `double` terlebih dahulu
- `double.TryParse(input, out ipk)` mencoba mengubah string menjadi angka. Jika berhasil method ini mengembalikan `true` dan hasilnya disimpan ke variabel `ipk` lewat parameter `out`. Jika gagal karena user mengetik huruf maka method mengembalikan `false` tanpa melempar exception
- Loop `while` terus meminta input ulang selama konversi gagal atau nilai berada di luar rentang 0 sampai 4 sehingga program tidak pernah berhenti akibat salah ketik
- Pada tampilan akhir dipakai penulisan `{ipk:F2}` di dalam kode agar IPK selalu tampil dengan dua angka desimal misalnya 3.75

#### Bagian 5 - Pesan pembuka memakai nama

```csharp
Console.WriteLine($"Halo, {nama}! Selamat datang :)");
```

Menggunakan string interpolation dengan penulisan `$"..."` sehingga isi variabel `nama` yang berada di dalam kurung kurawal langsung disisipkan ke dalam string.

#### Bagian 6 - Tampilan biodata

```csharp
Console.WriteLine("=== BIODATA MAHASISWA ===");
Console.WriteLine($"Nama     : {nama}");
Console.WriteLine($"NIM      : {nim}");
Console.WriteLine($"Prodi    : {prodi}");
Console.WriteLine($"Semester : {semester}");
Console.WriteLine($"IPK      : {ipk:F2}");
```

Menampilkan kembali seluruh data yang sudah diinput dan semuanya memakai string interpolation.

#### Bagian 7 - Output

```csharp
Console.WriteLine();
Console.WriteLine("\"Kalo bisa besok, besok aja!\"");
Console.WriteLine();
Console.WriteLine("Exit!");
```

Output kreatif berupa slogan kelas. Tanda kutip ganda di dalam string ditulis memakai escape `\"` agar tanda kutipnya ikut tercetak mengapit slogan. Baris terakhir mencetak pesan penutup Exit! sebelum program berakhir.

### Usage

```bash
cd Hand-on/BioMahasiswa
dotnet run
```

### Bukti

![Hasil eksekusi](proof.png)

---

## Refleksi

### 1. Apa perbedaan SDK dan Runtime?

SDK atau Software Development Kit adalah toolkit pengembangan yang berisi compiler, template project, dan .NET CLI. SDK dipakai untuk membuat, membangun, dan mem-publish aplikasi. Sedangkan Runtime adalah lingkungan eksekusi berupa CLR beserta pustaka dasar yang dipakai untuk menjalankan aplikasi .NET yang sudah jadi. Singkatnya, SDK untuk mengembangkan sementara Runtime untuk menjalankan. SDK sudah memuat Runtime di dalamnya tetapi Runtime tidak memuat SDK.

### 2. Apa fungsi file .csproj?

File .csproj adalah file project berformat XML yang menyimpan konfigurasi build. Di dalamnya tercantum target framework seperti `net10.0`, tipe output, referensi package NuGet, serta setting compiler seperti `Nullable` dan `ImplicitUsings`. Perintah `dotnet build` dan `dotnet run` membaca file ini untuk mengetahui cara project dikompilasi dan dependensi apa saja yang perlu di-restore.

### 3. Mengapa perintah dotnet run dapat menjalankan project?

Perintah `dotnet run` adalah perintah .NET CLI yang melakukan tiga tahap sekaligus. Tahap pertama adalah restore dependensi yang tercantum di file .csproj. Tahap kedua adalah build yaitu mengompilasi kode C# menjadi assembly. Tahap ketiga adalah mengeksekusi hasil build tersebut di atas .NET Runtime. Jadi satu perintah `dotnet run` sebenarnya menggabungkan proses kompilasi dan proses menjalankan program.

### 4. Apa yang terjadi jika SDK belum terinstal tetapi Runtime tersedia?

Aplikasi .NET yang sudah dibangun tetap bisa dijalankan karena Runtime memang cukup untuk eksekusi. Namun kita tidak bisa melakukan development. Kita tidak bisa membuat project baru lewat `dotnet new`, tidak bisa mengompilasi lewat `dotnet build`, tidak bisa mem-publish, dan `dotnet run` juga gagal karena tahap build tidak mungkin dilakukan tanpa compiler yang hanya ada di SDK.

### 5. Bagian praktikum mana yang paling mudah dan paling menantang?

Menurut saya bagian yang paling mudah adalah membuat project console dan program `Console.WriteLine()` sederhana karena semuanya sudah dihandle oleh template `dotnet new console` sehingga tinggal dijalankan dan langsung berjalan. Bagian yang paling menantang adalah memahami pemakaian operator `??` karena `Console.ReadLine()` bisa mengembalikan `null`, serta penanganan konversi dari string ke double memakai `TryParse`.
