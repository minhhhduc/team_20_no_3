<?php

$config = [
    'paths' => [
        'sessions' => dirname(__DIR__) . '/storage/sessions',
        'avatars' => dirname(__DIR__) . '/storage/avatars',
    ],
    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'crm',
        'username' => 'root',
        'password' => '',
    ],
    'app_url' => 'http://localhost/crm',
    'mail_from' => '',
    'avatar_url' => './storage/avatars/',
];
