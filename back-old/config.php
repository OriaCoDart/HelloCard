<?php
// ======================================================
// Configuration file for HelloCard
// Centralizes database connection for HelloCard project
// ======================================================

// Database settings
$config['db'] = [
    'host'     => 'localhost',
    'name'     => 'baor1819_hellocard', // db o2switch
    'user'     => 'baor1819_hc_m4ster', // MySQL user o2switch
    'password' => 'monJoJodam<31!109',
    'charset'  => 'utf8mb4' // Recommended character set
];

// Mail settings (for sending test / real emails later)
$config['mail'] = [
    'no_reply' => 'no-reply@hellocard.ecographiste.fr', // sender address
    'reply_to' => 'contact@ecographiste.fr' // reply-to address
];

// App settings (optional, useful later)
$config['app'] = [
    'env' => 'development', // development | production
    'debug' => true
];
