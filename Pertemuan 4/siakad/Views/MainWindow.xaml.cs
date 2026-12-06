using System.Windows;
using StudentDashboardApp.ViewModels;

namespace StudentDashboardApp.Views
{
    public partial class MainWindow : Window
    {
        private readonly MainViewModel _viewModel;

        public MainWindow(string userName)
        {
            InitializeComponent();
            _viewModel = new MainViewModel(userName);
            _viewModel.LogoutRequested += OnLogoutRequested;
            DataContext = _viewModel;
        }

        private void OnLogoutRequested()
        {
            new LoginWindow().Show();
            Close();
        }
    }
}
