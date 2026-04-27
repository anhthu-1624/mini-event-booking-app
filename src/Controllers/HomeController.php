<?php

namespace App\Controllers;

class HomeController
{
    public function index(array $config, array $events): array
{
    return [
        'title' => 'Mini Event Booking App',
        'app_name' => $config['app']['name'],
        'organizer' => $config['app']['organizer'],
        'app_env' => $config['app']['env'],
        // Ép kiểu tuyệt đối ở đây
        'app_debug' => (bool)$config['app']['debug'], 
        'events' => $events
    ];
}
}