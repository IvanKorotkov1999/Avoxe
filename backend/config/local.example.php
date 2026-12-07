<?php

// Copy to local.php for local development and fill in real values.
return [
    'cookieValidationKey' => 'put-a-long-random-string-here',
    // Token for POST /api/system/migrate (used by the deploy workflow).
    'deployToken' => '',
    'db' => [
        'dsn' => 'mysql:host=127.0.0.1;dbname=avoxe',
        'username' => 'root',
        'password' => '',
    ],
];
