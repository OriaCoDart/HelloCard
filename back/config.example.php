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
