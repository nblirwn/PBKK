using System;
using System.Collections.Generic;
using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Linq;
using System.Windows;
using System.Windows.Data;
using System.Windows.Input;
using StudentManager.Data;
using StudentManager.Models;

namespace StudentManager.ViewModels
{
    public class StudentViewModel : ViewModelBase
    {
        public static readonly string[] DaftarJurusan =
        {
            "Informatika",
            "Sistem Informasi"
        };

        private readonly StudentRepository _repository;

        public ObservableCollection<Student> Students { get; } = new ObservableCollection<Student>();
        public ICollectionView StudentsView { get; }
        public string[] JurusanList => DaftarJurusan;

        private Student _selected;
        private Student _selectedStudent;
        private string _searchText = "";
        private string _errorMessage = "";
        private string _successMessage = "";

        public Student Selected
        {
            get => _selected;
            set
            {
                if (SetProperty(ref _selected, value))
                {
                    OnPropertyChanged(nameof(HasSelection));
                }
            }
        }

        public Student SelectedStudent
        {
            get => _selectedStudent;
            set
            {
                if (SetProperty(ref _selectedStudent, value))
                {
                    OnPropertyChanged(nameof(FormTitle));
                    OnPropertyChanged(nameof(SaveLabel));
                    OnPropertyChanged(nameof(BisaEditNim));
                    OnPropertyChanged(nameof(IsLaki));
                    OnPropertyChanged(nameof(IsPerempuan));
                }
            }
        }

        public bool HasSelection => Selected != null;

        public string SearchText
        {
            get => _searchText;
            set
            {
                if (SetProperty(ref _searchText, value))
                {
                    if (string.IsNullOrWhiteSpace(value))
                    {
                        MuatData();
                    }
                    else
                    {
                        StudentsView.Refresh();
                        OnPropertyChanged(nameof(JumlahDitampilkan));
                    }
                }
            }
        }

        public string ErrorMessage
        {
            get => _errorMessage;
            set => SetProperty(ref _errorMessage, value);
        }

        public string SuccessMessage
        {
            get => _successMessage;
            set => SetProperty(ref _successMessage, value);
        }

        public bool SedangEdit => SelectedStudent != null && SelectedStudent.Id != 0;
        public string FormTitle => SedangEdit ? "Edit Data Mahasiswa" : "Tambah Data Mahasiswa";
        public string SaveLabel => SedangEdit ? "Perbarui" : "Simpan";
        public bool BisaEditNim => !SedangEdit;

        public bool IsLaki
        {
            get => SelectedStudent != null && SelectedStudent.Gender == "Laki-laki";
            set
            {
                if (value && SelectedStudent != null)
                {
                    SelectedStudent.Gender = "Laki-laki";
                    OnPropertyChanged(nameof(IsLaki));
                    OnPropertyChanged(nameof(IsPerempuan));
                }
            }
        }

        public bool IsPerempuan
        {
            get => SelectedStudent != null && SelectedStudent.Gender == "Perempuan";
            set
            {
                if (value && SelectedStudent != null)
                {
                    SelectedStudent.Gender = "Perempuan";
                    OnPropertyChanged(nameof(IsLaki));
                    OnPropertyChanged(nameof(IsPerempuan));
                }
            }
        }

        public int JumlahTotal => Students.Count;
        public int JumlahDitampilkan => StudentsView.Cast<object>().Count();

        public int TotalStudents => Students.Count;
        public int TotalInformatika => Students.Count(m => m.Jurusan == "Informatika");
        public int TotalSistemInformasi => Students.Count(m => m.Jurusan == "Sistem Informasi");
        public int TotalLakiLaki => Students.Count(m => m.Gender == "Laki-laki");
        public int TotalPerempuan => Students.Count(m => m.Gender == "Perempuan");

        public ICommand SaveCommand { get; }
        public ICommand DeleteCommand { get; }
        public ICommand ResetCommand { get; }
        public ICommand SearchCommand { get; }
        public ICommand EditCommand { get; }

        public StudentViewModel()
        {
            _repository = new StudentRepository();

            StudentsView = CollectionViewSource.GetDefaultView(Students);
            StudentsView.Filter = SaringMahasiswa;
            StudentsView.SortDescriptions.Add(
                new SortDescription(nameof(Student.Nama), ListSortDirection.Ascending));

            Students.CollectionChanged += (s, e) =>
            {
                OnPropertyChanged(nameof(JumlahTotal));
                OnPropertyChanged(nameof(JumlahDitampilkan));
                PerbaruiStatistik();
            };

            SaveCommand = new RelayCommand(Simpan);
            DeleteCommand = new RelayCommand(Hapus, () => HasSelection);
            ResetCommand = new RelayCommand(() => ResetForm());
            SearchCommand = new RelayCommand(Cari);
            EditCommand = new RelayCommand(MulaiEdit, () => HasSelection);

            ResetForm();
            MuatData();
        }

        private void MuatData()
        {
            try
            {
                List<Student> hasil = _repository.GetAll();

                Students.Clear();
                foreach (Student m in hasil)
                {
                    Students.Add(m);
                }
            }
            catch (Exception ex)
            {
                ErrorMessage = "Gagal memuat data dari database: " + ex.Message;
            }
        }

        private bool SaringMahasiswa(object obj)
        {
            if (!(obj is Student m))
            {
                return false;
            }

            if (string.IsNullOrWhiteSpace(SearchText))
            {
                return true;
            }

            string k = SearchText.Trim().ToLower();
            return m.NIM.ToLower().Contains(k)
                || m.Nama.ToLower().Contains(k)
                || m.Jurusan.ToLower().Contains(k);
        }

        private void Simpan()
        {
            ErrorMessage = "";
            SuccessMessage = "";

            Student m = SelectedStudent;
            if (m == null)
            {
                return;
            }

            string nim = m.NIM.Trim();
            string nama = m.Nama.Trim();
            string email = m.Email.Trim();

            string error =
                string.IsNullOrWhiteSpace(nim) ? "NIM harus diisi."
                : !nim.All(char.IsDigit) ? "NIM hanya boleh berisi angka."
                : m.Id == 0 && Students.Any(x => x.NIM == nim) ? "NIM sudah terdaftar."
                : string.IsNullOrWhiteSpace(nama) ? "Nama harus diisi."
                : string.IsNullOrWhiteSpace(m.Jurusan) ? "Pilih jurusan."
                : string.IsNullOrWhiteSpace(m.Gender) ? "Pilih jenis kelamin."
                : email != "" && !email.Contains("@") ? "Format email tidak valid."
                : null;

            if (error != null)
            {
                ErrorMessage = error;
                return;
            }

            m.NIM = nim;
            m.Nama = nama;
            m.Email = email;

            bool sedangUpdate = m.Id != 0;

            try
            {
                if (sedangUpdate)
                {
                    _repository.Update(m);
                }
                else
                {
                    _repository.Insert(m);
                }
            }
            catch (Exception ex)
            {
                ErrorMessage = "Gagal menyimpan ke database: " + ex.Message;
                return;
            }

            SuccessMessage = sedangUpdate
                ? "Data mahasiswa berhasil diperbarui."
                : "Data mahasiswa berhasil disimpan.";

            MuatData();
            ResetForm(clearMessages: false);
        }

        private void MulaiEdit()
        {
            ErrorMessage = "";
            SuccessMessage = "";

            if (Selected == null)
            {
                ErrorMessage = "Pilih data yang ingin diedit terlebih dahulu.";
                return;
            }

            SelectedStudent = new Student
            {
                Id = Selected.Id,
                NIM = Selected.NIM,
                Nama = Selected.Nama,
                Jurusan = Selected.Jurusan,
                Gender = Selected.Gender,
                Email = Selected.Email
            };
        }

        private void Hapus()
        {
            ErrorMessage = "";
            SuccessMessage = "";

            if (Selected == null)
            {
                return;
            }

            MessageBoxResult jawab = MessageBox.Show(
                $"Yakin ingin menghapus data \"{Selected.Nama}\"?",
                "Konfirmasi Hapus",
                MessageBoxButton.YesNo,
                MessageBoxImage.Question);

            if (jawab != MessageBoxResult.Yes)
            {
                return;
            }

            try
            {
                _repository.Delete(Selected.Id);
            }
            catch (Exception ex)
            {
                ErrorMessage = "Gagal menghapus data: " + ex.Message;
                return;
            }

            SuccessMessage = "Data mahasiswa berhasil dihapus.";

            MuatData();
            ResetForm(clearMessages: false);
        }

        private void Cari()
        {
            ErrorMessage = "";
            SuccessMessage = "";

            try
            {
                List<Student> hasil = string.IsNullOrWhiteSpace(SearchText)
                    ? _repository.GetAll()
                    : _repository.Search(SearchText.Trim());

                Students.Clear();
                foreach (Student m in hasil)
                {
                    Students.Add(m);
                }
            }
            catch (Exception ex)
            {
                ErrorMessage = "Gagal mencari data: " + ex.Message;
            }
        }

        private void ResetForm(bool clearMessages = true)
        {
            SelectedStudent = new Student();

            if (clearMessages)
            {
                ErrorMessage = "";
                SuccessMessage = "";
            }
        }

        private void PerbaruiStatistik()
        {
            OnPropertyChanged(nameof(TotalStudents));
            OnPropertyChanged(nameof(TotalInformatika));
            OnPropertyChanged(nameof(TotalSistemInformasi));
            OnPropertyChanged(nameof(TotalLakiLaki));
            OnPropertyChanged(nameof(TotalPerempuan));
        }
    }
}
