<?php

/**
 * @file config.example.php
 * @brief Example configuration file for database connection.
 *
 * Copy this file to `config.php` and update the values
 * with your real database credentials.
 *
 * IMPORTANT:
 * - Never commit `config.php` to GitHub (it is ignored in .gitignore).
 * - This example file is safe to share.
 */

/**
 * @var string $DB_HOST
 * Database host (e.g., localhost or IP address of the server).
 */
$DB_HOST = "localhost";

/**
 * @var string $DB_NAME
 * Database name for the project.
 */
$DB_NAME = "hellocard_db";

/**
 * @var string $DB_USER
 * Database username.
 */
$DB_USER = "username";

/**
 * @var string $DB_PASS
 * Database password (replace with a strong one in config.php).
 */
$DB_PASS = "password";

/**
 * @var string $DB_CHARSET
 * Character set to use for the database connection.
 */
$DB_CHARSET = "utf8mb4";

/**
 * Example PDO connection (to be used in your code).
 * Uncomment in `config.php` if you want to test directly.
 */
// try {
//     $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=$DB_CHARSET", $DB_USER, $DB_PASS);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     die("Database connection failed: " . $e->getMessage());
// }
