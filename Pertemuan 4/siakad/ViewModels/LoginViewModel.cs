using System;
using System.Windows.Input;

namespace StudentDashboardApp.ViewModels
{
    public class LoginViewModel : ViewModelBase
    {
        private const string UsernameValid = "admin";
        private const string PasswordValid = "1234";

        private string _username = "";
        private string _errorMessage = "";

        public string Username
        {
            get => _username;
            set => SetProperty(ref _username, value);
        }

        public string Password { get; set; } = "";

        public string ErrorMessage
        {
            get => _errorMessage;
            private set => SetProperty(ref _errorMessage, value);
        }

        public ICommand LoginCommand { get; }

        public event Action LoginSucceeded;

        public LoginViewModel()
        {
            LoginCommand = new RelayCommand(Login);
        }

        private void Login()
        {
            if (string.IsNullOrWhiteSpace(Username) || string.IsNullOrWhiteSpace(Password))
            {
                ErrorMessage = "Username dan password harus diisi.";
                return;
            }

            if (Username.Trim() == UsernameValid && Password == PasswordValid)
            {
                ErrorMessage = "";
                LoginSucceeded?.Invoke();
            }
            else
            {
                ErrorMessage = "Username atau password salah.";
            }
        }
    }
}
