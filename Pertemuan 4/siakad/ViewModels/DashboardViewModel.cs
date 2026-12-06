using System;
using System.Collections.Generic;
using System.Collections.ObjectModel;
using System.Linq;
using StudentDashboardApp.Models;
using StudentDashboardApp.Services;

namespace StudentDashboardApp.ViewModels
{
    public class DashboardViewModel : ViewModelBase
    {
        public class ProdiStat
        {
            public string Nama { get; set; }
            public int Jumlah { get; set; }
            public double Persen { get; set; }
            public double Sisa => 100 - Persen;
        }

        public ObservableCollection<Student> Students => StudentStore.Instance.Students;

        public List<ProdiStat> ProdiStats { get; private set; } = new List<ProdiStat>();
        public List<Student> Terbaru { get; private set; } = new List<Student>();

        private int _totalMahasiswa;
        private int _jumlahLaki;
        private int _jumlahPerempuan;
        private string _rataRataUmur = "0 th";
        private bool _isEmpty = true;

        public int TotalMahasiswa { get => _totalMahasiswa; private set => SetProperty(ref _totalMahasiswa, value); }
        public int JumlahLaki { get => _jumlahLaki; private set => SetProperty(ref _jumlahLaki, value); }
        public int JumlahPerempuan { get => _jumlahPerempuan; private set => SetProperty(ref _jumlahPerempuan, value); }
        public string RataRataUmur { get => _rataRataUmur; private set => SetProperty(ref _rataRataUmur, value); }
        public bool IsEmpty { get => _isEmpty; private set => SetProperty(ref _isEmpty, value); }

        public DashboardViewModel()
        {
            Students.CollectionChanged += (s, e) => UpdateStats();
            UpdateStats();
        }

        private void UpdateStats()
        {
            TotalMahasiswa = Students.Count;
            JumlahLaki = Students.Count(m => m.JenisKelamin == "Laki-laki");
            JumlahPerempuan = Students.Count(m => m.JenisKelamin == "Perempuan");
            IsEmpty = Students.Count == 0;

            RataRataUmur = Students.Count == 0
                ? "0 th"
                : $"{Students.Average(m => m.Umur):0.0} th";

            ProdiStats = Students
                .GroupBy(m => m.Prodi)
                .Select(g => new ProdiStat
                {
                    Nama = g.Key,
                    Jumlah = g.Count(),
                    Persen = Math.Round(100.0 * g.Count() / Students.Count, 1)
                })
                .OrderByDescending(p => p.Jumlah)
                .ToList();
            OnPropertyChanged(nameof(ProdiStats));

            Terbaru = Students
                .OrderByDescending(m => m.DitambahkanPada)
                .Take(5)
                .ToList();
            OnPropertyChanged(nameof(Terbaru));
        }
    }
}
