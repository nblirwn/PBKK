using System.Windows;
using System.Windows.Input;
using StudentDashboardApp.ViewModels;

namespace StudentDashboardApp.Views
{
    public partial class LoginWindow : Window
    {
        private readonly LoginViewModel _viewModel = new LoginViewModel();

        public LoginWindow()
        {
            InitializeComponent();
            _viewModel.LoginSucceeded += OnLoginSucceeded;
            DataContext = _viewModel;
            txtUsername.Focus();
        }

        private void TxtPassword_PasswordChanged(object sender, RoutedEventArgs e)
        {
            _viewModel.Password = txtPassword.Password;
        }

        protected override void OnKeyDown(KeyEventArgs e)
        {
            base.OnKeyDown(e);
            if (e.Key == Key.Enter && _viewModel.LoginCommand.CanExecute(null))
            {
                _viewModel.LoginCommand.Execute(null);
            }
        }

        private void OnLoginSucceeded()
        {
            MainWindow main = new MainWindow(_viewModel.Username);
            main.Show();
            Close();
        }
    }
}
