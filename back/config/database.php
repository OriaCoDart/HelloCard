<?php
// ======================================================
// Database configuration for HelloCard
// Centralizes database connection parameters
// ======================================================

// Database connection parameters
$db_host = "localhost";                    // o2switch MySQL server
$db_name = "baor1819_hellocard";          // Database name on o2switch  
$db_user = "baor1819_hc_m4ster";          // MySQL user for HelloCard
$db_password = "monJoJodam<31!109";   // MySQL 
$db_charset = "utf8mb4";                  // Character set for international support

// PDO options for security and performance
$db_options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,    // Throw exceptions on errors
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Return associative arrays
    PDO::ATTR_EMULATE_PREPARES => false               // Use real prepared statements
];

echo "DB Host: $db_host<br>";
echo "DB Name: $db_name<br>";
