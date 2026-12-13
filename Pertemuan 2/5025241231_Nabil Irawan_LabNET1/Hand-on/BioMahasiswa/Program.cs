Console.WriteLine("╔═══════════════════════════════╗");
Console.WriteLine("║   PROGRAM BIODATA MAHASISWA   ║");
Console.WriteLine("╚═══════════════════════════════╝");

Console.Write("Nama     : ");
string nama = Console.ReadLine() ?? "";

Console.Write("NIM      : ");
string nim = Console.ReadLine() ?? "";

Console.Write("Prodi    : ");
string prodi = Console.ReadLine() ?? "";

Console.Write("Semester : ");
string semester = Console.ReadLine() ?? "";

Console.Write("IPK      : ");
double ipk;
while (!double.TryParse(Console.ReadLine(), out ipk) || ipk < 0 || ipk > 4)
{
    Console.Write("  IPK tidak valid! Masukkan angka 0-4: ");
}

Console.WriteLine();

Console.WriteLine($"Halo, {nama}! Selamat datang :)");
Console.WriteLine();

Console.WriteLine("=== BIODATA MAHASISWA ===");
Console.WriteLine($"Nama     : {nama}");
Console.WriteLine($"NIM      : {nim}");
Console.WriteLine($"Prodi    : {prodi}");
Console.WriteLine($"Semester : {semester}");
Console.WriteLine($"IPK      : {ipk:F2}");

Console.WriteLine();
Console.WriteLine("\"Kalo bisa besok, besok aja!\"");
Console.WriteLine();
Console.WriteLine("Exit!");
