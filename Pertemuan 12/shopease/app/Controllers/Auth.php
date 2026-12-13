<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login(): string
    {
        if (session()->get('logged_in')) {
            header('Location: ' . site_url('/'));
            exit;
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $validation = service('validation');
        $validation->setRules([
            'email'    => 'required|valid_email',
            'password' => 'required',
        ]);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $users    = new UserModel();
        $user     = $users->findByEmail($email);

        
        
        if ($user === null || ! password_verify($password, $user['password'])) {
            
            $tries = session('login_tries') ?? [];
            $key   = 'login_' . md5((string) $this->request->getIPAddress());
            $count = $tries[$key] ?? 0;

            if ($count >= 5) {
                return redirect()->back()->withInput()
                    ->with('error', 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.');
            }

            $tries[$key] = $count + 1;
            session()->set('login_tries', $tries);

            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->remove('login_tries');
        session()->regenerate(); 

        session()->set([
            'user_id'  => $user['id'],
            'name'     => $user['name'],
            'email'    => $user['email'],
            'role'     => $user['role'],
            'logged_in'=> true,
        ]);

        $redirect = session('redirect_after_login');
        session()->remove('redirect_after_login');

        if ($redirect !== null) {
            return redirect()->to($redirect);
        }

        return redirect()->to($user['role'] === 'customer' ? url_to('home') : url_to('admin.dashboard'));
    }

    public function register(): string
    {
        if (session()->get('logged_in')) {
            header('Location: ' . site_url('/'));
            exit;
        }

        return view('auth/register');
    }

    public function attemptRegister()
    {
        $validation = service('validation');
        $validation->setRules([
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[8]|regex_match[/^(?=.*[A-Za-z])(?=.*\d).+$/]',
            'confirm'  => 'required|matches[password]',
        ], [
            'password' => [
                'regex_match' => 'Password minimal 8 karakter dan harus berisi huruf dan angka.',
            ],
            'confirm'  => [
                'matches' => 'Konfirmasi password tidak sama.',
            ],
        ]);

        if (! $validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $users = new UserModel();
        $users->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'     => 'customer',
        ]);

        return redirect()->to(url_to('auth.login'))->with('success', 'Registrasi berhasil. Silakan masuk.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(url_to('home'));
    }
}
