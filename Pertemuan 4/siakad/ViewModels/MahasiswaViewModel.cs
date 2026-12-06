using System;
using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Linq;
using System.Windows;
using System.Windows.Data;
using System.Windows.Input;
using StudentDashboardApp.Models;
using StudentDashboardApp.Services;

namespace StudentDashboardApp.ViewModels
{
    public class MahasiswaViewModel : ViewModelBase
    {
        public static readonly string[] DaftarProdi =
        {
            "Teknik Informatika",
            "Sistem Informasi",
            "Teknik Komputer",
            "Manajemen",
            "Akuntansi"
        };

        public ObservableCollection<Student> Students => StudentStore.Instance.Students;
        public ICollectionView StudentsView { get; }
        public string[] ProdiList => DaftarProdi;

        private string _keyword = "";
        private Student _selected;

        public string Keyword
        {
            get => _keyword;
            set
            {
                if (SetProperty(ref _keyword, value))
                {
                    StudentsView.Refresh();
                    OnPropertyChanged(nameof(JumlahDitampilkan));
                }
            }
        }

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

        public bool HasSelection => Selected != null;
        public int JumlahTotal => Students.Count;
        public int JumlahDitampilkan => StudentsView.Cast<object>().Count();

        private Student _yangDiedit;
        private bool _isEditMode;

        private string _nim = "";
        private string _nama = "";
        private string _selectedProdi;
        private bool _isLaki;
        private bool _isPerempuan;
        private DateTime? _tanggalLahir;
        private string _alamat = "";
        private string _noTelepon;
        private string _errorMessage = "";
        private string _successMessage = "";

        public string Nim { get => _nim; set => SetProperty(ref _nim, value); }
        public string Nama { get => _nama; set => SetProperty(ref _nama, value); }
        public string SelectedProdi { get => _selectedProdi; set => SetProperty(ref _selectedProdi, value); }

        public bool IsLaki
        {
            get => _isLaki;
            set
            {
                if (SetProperty(ref _isLaki, value) && value)
                {
                    IsPerempuan = false;
                }
            }
        }

        public bool IsPerempuan
        {
            get => _isPerempuan;
            set
            {
                if (SetProperty(ref _isPerempuan, value) && value)
                {
                    IsLaki = false;
                }
            }
        }

        public DateTime? TanggalLahir { get => _tanggalLahir; set => SetProperty(ref _tanggalLahir, value); }
        public string Alamat { get => _alamat; set => SetProperty(ref _alamat, value); }
        public string NoTelepon { get => _noTelepon; set => SetProperty(ref _noTelepon, value); }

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

        public bool IsEditMode
        {
            get => _isEditMode;
            set
            {
                if (SetProperty(ref _isEditMode, value))
                {
                    OnPropertyChanged(nameof(FormTitle));
                    OnPropertyChanged(nameof(SaveLabel));
                    OnPropertyChanged(nameof(BisaEditNim));
                }
            }
        }

        public string FormTitle => IsEditMode ? "Edit Data Mahasiswa" : "Tambah Mahasiswa";
        public string SaveLabel => IsEditMode ? "Perbarui" : "Simpan";
        public bool BisaEditNim => !IsEditMode;

        public ICommand SaveCommand { get; }
        public ICommand ResetCommand { get; }
        public ICommand EditCommand { get; }
        public ICommand DeleteCommand { get; }

        public MahasiswaViewModel()
        {
            StudentsView = CollectionViewSource.GetDefaultView(Students);
            StudentsView.Filter = SaringMahasiswa;
            StudentsView.SortDescriptions.Add(
                new SortDescription(nameof(Student.Nama), ListSortDirection.Ascending));

            Students.CollectionChanged += (s, e) =>
            {
                OnPropertyChanged(nameof(JumlahTotal));
                OnPropertyChanged(nameof(JumlahDitampilkan));
            };

            SaveCommand = new RelayCommand(Simpan);
            ResetCommand = new RelayCommand(() => ResetForm());
            EditCommand = new RelayCommand(MulaiEdit);
            DeleteCommand = new RelayCommand(Hapus);
        }

        private bool SaringMahasiswa(object obj)
        {
            if (!(obj is Student m))
            {
                return false;
            }

            if (string.IsNullOrWhiteSpace(Keyword))
            {
                return true;
            }

            string k = Keyword.Trim().ToLower();
            return m.Nim.ToLower().Contains(k)
                || m.Nama.ToLower().Contains(k)
                || m.Prodi.ToLower().Contains(k);
        }

        private void Simpan()
        {
            ErrorMessage = "";
            SuccessMessage = "";

            string nim = Nim.Trim();
            string nama = Nama.Trim();
            string prodi = SelectedProdi ?? "";
            string jk = IsLaki ? "Laki-laki" : IsPerempuan ? "Perempuan" : "";
            string alamat = Alamat.Trim();
            string telepon = NoTelepon?.Trim() ?? "";

            string error =
                string.IsNullOrWhiteSpace(nim) ? "NIM harus diisi."
                : !nim.All(char.IsDigit) ? "NIM hanya boleh berisi angka."
                : nim.Length < 8 ? "NIM minimal 8 digit."
                : _yangDiedit == null && Students.Any(m => m.Nim == nim) ? "NIM sudah terdaftar."
                : string.IsNullOrWhiteSpace(nama) ? "Nama harus diisi."
                : string.IsNullOrEmpty(prodi) ? "Pilih program studi."
                : jk == "" ? "Pilih jenis kelamin."
                : TanggalLahir == null ? "Pilih tanggal lahir."
                : TanggalLahir.Value.Date > DateTime.Today ? "Tanggal lahir tidak boleh di masa depan."
                : string.IsNullOrWhiteSpace(alamat) ? "Alamat harus diisi."
                : string.IsNullOrWhiteSpace(telepon) ? "Nomor telepon harus diisi."
                : !telepon.All(char.IsDigit) ? "Nomor telepon hanya boleh berisi angka."
                : telepon.Length < 10 || telepon.Length > 13 ? "Nomor telepon harus 10-13 digit."
                : null;

            if (error != null)
            {
                ErrorMessage = error;
                return;
            }

            bool sedangUpdate = _yangDiedit != null;

            if (_yangDiedit == null)
            {
                Students.Add(new Student
                {
                    Nim = nim,
                    Nama = nama,
                    Prodi = prodi,
                    JenisKelamin = jk,
                    TanggalLahir = TanggalLahir.Value,
                    Alamat = alamat,
                    NoTelepon = telepon
                });
            }
            else
            {
                _yangDiedit.Nama = nama;
                _yangDiedit.Prodi = prodi;
                _yangDiedit.JenisKelamin = jk;
                _yangDiedit.TanggalLahir = TanggalLahir.Value;
                _yangDiedit.Alamat = alamat;
                _yangDiedit.NoTelepon = telepon;
                _yangDiedit.DitambahkanPada = DateTime.Now;
            }

            ResetForm(clearMessages: false);
            SuccessMessage = sedangUpdate
                ? "Data mahasiswa berhasil diperbarui."
                : "Data mahasiswa berhasil disimpan.";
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

            _yangDiedit = Selected;
            Nim = _yangDiedit.Nim;
            Nama = _yangDiedit.Nama;
            SelectedProdi = _yangDiedit.Prodi;
            IsLaki = _yangDiedit.JenisKelamin == "Laki-laki";
            IsPerempuan = _yangDiedit.JenisKelamin == "Perempuan";
            TanggalLahir = _yangDiedit.TanggalLahir;
            Alamat = _yangDiedit.Alamat;
            NoTelepon = _yangDiedit.NoTelepon;
            IsEditMode = true;
        }

        private void Hapus()
        {
            ErrorMessage = "";
            SuccessMessage = "";

            if (Selected == null)
            {
                ErrorMessage = "Pilih data yang ingin dihapus terlebih dahulu.";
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

            Student terpilih = Selected;
            Students.Remove(terpilih);

            if (_yangDiedit == terpilih)
            {
                ResetForm();
            }

            SuccessMessage = "Data mahasiswa berhasil dihapus.";
        }

        private void ResetForm(bool clearMessages = true)
        {
            _yangDiedit = null;
            IsEditMode = false;

            Nim = "";
            Nama = "";
            SelectedProdi = null;
            IsLaki = false;
            IsPerempuan = false;
            TanggalLahir = null;
            Alamat = "";
            NoTelepon = "";

            if (clearMessages)
            {
                ErrorMessage = "";
                SuccessMessage = "";
            }
        }
    }
}
