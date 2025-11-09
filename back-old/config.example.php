<?php

/**
 * Example configuration file for the HelloCard database
 * 
 * ⚠️ This file is just a template. 
 * ⚠️ Never put your real credentials here.
 * 
 * Copy this file as `config.php` and fill in your actual connection details.
 */

return [
    'db' => [
        'host' => 'localhost',               // MySQL host (usually 'localhost')
        'dbname' => 'baorXXXX_hellocard',    // Database name on o2switch
        'username' => 'baorXXXX_hc_user',    // MySQL username
        'password' => 'YOUR_PASSWORD',       // MySQL password
        'charset'  => 'utf8mb4'              // Recommended character set
    ],

    'mail' => [
        'no_reply' => 'no-reply@hellocard.ecographiste.fr', // Outgoing sender email
        'reply_to' => 'contact@ecographiste.fr'             // Default reply-to email
    ]
];
<?php
/**
 * @file config.example.php
 * @brief Configuration template for HelloCard Back-Office
 * @author Oriane Barreau
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_secure_password');
define('DB_CHARSET', 'utf8mb4');

// Mail Configuration (Brevo)
define('MAIL_HOST', 'smtp-relay.brevo.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'your_brevo_email@example.com');
define('MAIL_PASS', 'your_brevo_api_key');
define('MAIL_FROM', 'noreply@hellocard.ecographiste.fr');
define('MAIL_FROM_NAME', 'HelloCard');

// JWT Configuration
define('JWT_SECRET', 'your_random_jwt_secret_key_here');
define('JWT_EXPIRATION', 3600);

// Application Environment
define('APP_ENV', 'development');
define('APP_DEBUG', true);
