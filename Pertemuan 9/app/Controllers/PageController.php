<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class PageController extends BaseController
{
    public function about(): string
    {
        return view('pages/about', ['title' => 'Tentang GoCourt']);
    }

    public function contact(): string
    {
        return view('pages/contact', ['title' => 'Kontak']);
    }

    public function sendMessage()
    {
        $rules = [
            'name'    => 'required|min_length[3]',
            'email'   => 'required|valid_email',
            'subject' => 'required|min_length[3]',
            'body'    => 'required|min_length[10]',
        ];

        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', service('validation')->getErrors());
        }

        return redirect()->to('contact')->with('success', 'Thank you, your message has been sent.');
    }
}
