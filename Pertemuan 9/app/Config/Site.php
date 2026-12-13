<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    public string $appName = 'GoCourt';

    public int $maxDurationHours = 4;
    public int $maxActiveBookings = 3;
}
