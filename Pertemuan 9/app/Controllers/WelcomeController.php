<?php

namespace App\Controllers;

use CodeIgniter\CodeIgniter;
use App\Controllers\BaseController;

class WelcomeController extends BaseController
{
    public function index(): string
    {
        return view('welcome/index', [
            'title'   => 'Welcome',
            'runtime' => [
                'Versi CodeIgniter' => CodeIgniter::CI_VERSION,
                'Versi PHP'         => PHP_VERSION,
                'Zona Waktu'        => app_timezone(),
                'Database'          => db_connect()->getDatabase(),
            ],
            'folders' => [
                'app/'     => 'Application code: Config, Controllers, Models, Views, Filters, Migrations, and Seeds.',
                'public/'  => 'The only folder reachable from the browser: index.php and assets such as CSS, JS, and images.',
                'writable/'=> 'Writable by the application: cache, logs, and sessions.',
                'vendor/'  => 'Composer install output: the CodeIgniter framework and its dependencies.',
                'tests/'   => 'Automated tests written with PHPUnit.',
            ],
        ]);
    }
}
