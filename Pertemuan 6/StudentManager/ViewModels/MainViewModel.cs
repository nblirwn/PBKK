namespace StudentManager.ViewModels
{
    public class MainViewModel : ViewModelBase
    {
        private readonly DashboardViewModel _dashboard;
        private readonly StudentViewModel _mahasiswa;

        private object _currentViewModel;
        private bool _isDashboardSelected;
        private bool _isMahasiswaSelected;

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

        public MainViewModel()
        {
            _mahasiswa = new StudentViewModel();
            _dashboard = new DashboardViewModel(_mahasiswa.Students);

            IsDashboardSelected = true;
        }
    }
}
