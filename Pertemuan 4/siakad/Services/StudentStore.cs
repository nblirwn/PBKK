using System;
using System.Collections.ObjectModel;
using StudentDashboardApp.Models;

namespace StudentDashboardApp.Services
{
    public class StudentStore
    {
        private static readonly Lazy<StudentStore> _instance = new Lazy<StudentStore>(() => new StudentStore());

        public static StudentStore Instance => _instance.Value;

        public ObservableCollection<Student> Students { get; } = new ObservableCollection<Student>();

        private StudentStore()
        {
            Students.Add(new Student
            {
                Nim = "5025201001",
                Nama = "Budi Santoso",
                Prodi = "Teknik Informatika",
                JenisKelamin = "Laki-laki",
                TanggalLahir = new DateTime(2002, 4, 12),
                Alamat = "Jl. Kaliwaru No. 12, Surabaya",
                NoTelepon = "081234567801"
            });
            Students.Add(new Student
            {
                Nim = "5025201002",
                Nama = "Siti Rahayu",
                Prodi = "Sistem Informasi",
                JenisKelamin = "Perempuan",
                TanggalLahir = new DateTime(2003, 1, 25),
                Alamat = "Jl. Semolowaru No. 5, Surabaya",
                NoTelepon = "081234567802"
            });
            Students.Add(new Student
            {
                Nim = "5025201003",
                Nama = "Andi Pratama",
                Prodi = "Teknik Informatika",
                JenisKelamin = "Laki-laki",
                TanggalLahir = new DateTime(2002, 9, 3),
                Alamat = "Jl. Tegalsari No. 27, Surabaya",
                NoTelepon = "081234567803"
            });
            Students.Add(new Student
            {
                Nim = "5025201004",
                Nama = "Dewi Lestari",
                Prodi = "Manajemen",
                JenisKelamin = "Perempuan",
                TanggalLahir = new DateTime(2003, 7, 18),
                Alamat = "Jl. Manyar No. 9, Surabaya",
                NoTelepon = "081234567804"
            });
        }
    }
}
