using System;
using System.Windows.Input;

namespace StudentDashboardApp.ViewModels
{
    public class MainViewModel : ViewModelBase
    {
        private readonly DashboardViewModel _dashboard = new DashboardViewModel();
        private readonly MahasiswaViewModel _mahasiswa = new MahasiswaViewModel();

        private object _currentViewModel;
        private bool _isDashboardSelected;
        private bool _isMahasiswaSelected;

        public string UserName { get; }
        public string Initial { get; }

        public object CurrentViewModel
        {
            get => _currentViewModel;
            private set => SetProperty(ref _currentViewModel, value);
        }

        public bool IsDashboardSelected
        {
            get => _isDashboardSelected;
            set
            {
                if (SetProperty(ref _isDashboardSelected, value) && value)
                {
                    CurrentViewModel = _dashboard;
                }
            }
        }

        public bool IsMahasiswaSelected
        {
            get => _isMahasiswaSelected;
            set
            {
                if (SetProperty(ref _isMahasiswaSelected, value) && value)
                {
                    CurrentViewModel = _mahasiswa;
                }
            }
        }

        public ICommand LogoutCommand { get; }

        public event Action LogoutRequested;

        public MainViewModel(string userName)
        {
            UserName = string.IsNullOrWhiteSpace(userName) ? "Admin" : userName.Trim();
            Initial = char.ToUpper(UserName[0]).ToString();

            LogoutCommand = new RelayCommand(() => LogoutRequested?.Invoke());

            IsDashboardSelected = true;
        }
    }
}
