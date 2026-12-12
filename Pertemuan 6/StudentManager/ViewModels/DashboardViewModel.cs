using System;
using System.Collections.Generic;
using System.Collections.ObjectModel;
using System.Linq;
using StudentManager.Models;

namespace StudentManager.ViewModels
{
    public class DashboardViewModel : ViewModelBase
    {
        public class JurusanStat
        {
            public string Nama { get; set; }
            public int Jumlah { get; set; }
            public double Persen { get; set; }
            public double Sisa => 100 - Persen;
        }

        public ObservableCollection<Student> Students { get; }

        public List<JurusanStat> JurusanStats { get; private set; } = new List<JurusanStat>();
        public List<Student> Terbaru { get; private set; } = new List<Student>();

        private int _totalStudents;
        private int _totalInformatika;
        private int _totalSistemInformasi;
        private int _totalLakiLaki;
        private int _totalPerempuan;
        private bool _isEmpty = true;

        public int TotalStudents { get => _totalStudents; private set => SetProperty(ref _totalStudents, value); }
        public int TotalInformatika { get => _totalInformatika; private set => SetProperty(ref _totalInformatika, value); }
        public int TotalSistemInformasi { get => _totalSistemInformasi; private set => SetProperty(ref _totalSistemInformasi, value); }
        public int TotalLakiLaki { get => _totalLakiLaki; private set => SetProperty(ref _totalLakiLaki, value); }
        public int TotalPerempuan { get => _totalPerempuan; private set => SetProperty(ref _totalPerempuan, value); }
        public bool IsEmpty { get => _isEmpty; private set => SetProperty(ref _isEmpty, value); }

        public DashboardViewModel(ObservableCollection<Student> students)
        {
            Students = students;
            Students.CollectionChanged += (s, e) => UpdateStats();
            UpdateStats();
        }

        private void UpdateStats()
        {
            TotalStudents = Students.Count;
            TotalInformatika = Students.Count(m => m.Jurusan == "Informatika");
            TotalSistemInformasi = Students.Count(m => m.Jurusan == "Sistem Informasi");
            TotalLakiLaki = Students.Count(m => m.Gender == "Laki-laki");
            TotalPerempuan = Students.Count(m => m.Gender == "Perempuan");
            IsEmpty = Students.Count == 0;

            JurusanStats = Students
                .GroupBy(m => m.Jurusan)
                .Select(g => new JurusanStat
                {
                    Nama = g.Key,
                    Jumlah = g.Count(),
                    Persen = Math.Round(100.0 * g.Count() / Students.Count, 1)
                })
                .OrderByDescending(p => p.Jumlah)
                .ToList();
            OnPropertyChanged(nameof(JurusanStats));

            Terbaru = Students
                .Take(5)
                .ToList();
            OnPropertyChanged(nameof(Terbaru));
        }
    }
}
