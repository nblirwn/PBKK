<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Controllers\BaseController;

class AuthController extends BaseController
{
    public function login(): string
    {
        if (session('user_id') !== null) {
            return redirect()->to($this->dashboardFor(session('user_role')));
        }

        return view('auth/login', ['title' => 'Masuk']);
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('error', 'Username and password are required.');
        }

        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');
        $user     = model(UserModel::class)->findByUsername($username);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Wrong username or password.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id'   => (int) $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);

        $target = session('redirect_url') ?? $this->dashboardFor($user['role']);
        session()->remove('redirect_url');

        return redirect()->to($target)->with('success', 'Welcome, ' . $user['name'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'You have signed out.');
    }

    private function dashboardFor(string $role): string
    {
        return $role === 'admin' ? 'admin' : 'member';
    }
}
