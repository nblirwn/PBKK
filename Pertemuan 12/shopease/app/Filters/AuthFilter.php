<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;


class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = [])
    {
        $arguments = $arguments ?? [];
        $session   = session();

        if (! $session->get('logged_in')) {
            $session->set('redirect_after_login', current_url());

            return redirect()->to(url_to('auth.login'))
                ->with('error', 'Silakan masuk terlebih dahulu.');
        }

        
        if ($arguments === []) {
            return;
        }

        $role = $session->get('role');

        
        $user = (new \App\Models\UserModel())->find($session->get('user_id'));

        if ($user === null || ! in_array($user['role'], $arguments, true)) {
            return redirect()->to(url_to('home'))->with('error', 'Anda tidak punya akses ke halaman tersebut.');
        }

        $session->set('role', $user['role']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = [])
    {
    }
}
