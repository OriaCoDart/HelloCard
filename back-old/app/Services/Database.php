<?php

/**
 * @file Database.php
 * @brief Database connection service for HelloCard
 * @details Secure PDO connection with manual .env loading
 * @author Oriane Barreau
 * @version 2.2 - FIXED
 */

class Database
{
    private static $connection = null;
    private static $envLoaded = false;

    public static function getConnection()
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        try {
            // Load .env only once
            if (!self::$envLoaded) {
                self::loadEnvFile();
                self::$envLoaded = true;
            }

            $host = getenv('DB_HOST') ?: $_ENV['DB_HOST'] ?? 'localhost';
            $dbname = getenv('DB_NAME') ?: $_ENV['DB_NAME'] ?? '';
            $username = getenv('DB_USER') ?: $_ENV['DB_USER'] ?? '';
            $password = getenv('DB_PASSWORD') ?: $_ENV['DB_PASSWORD'] ?? '';
            $charset = getenv('DB_CHARSET') ?: $_ENV['DB_CHARSET'] ?? 'utf8mb4';

            if (empty($dbname) || empty($username)) {
                throw new Exception("Database credentials missing in .env file");
            }

            $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false
            ];

            self::$connection = new PDO($dsn, $username, $password, $options);

            return self::$connection;
        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }

    private static function loadEnvFile()
    {
        $envPath = __DIR__ . '/../../.env';

        if (!file_exists($envPath)) {
            throw new Exception(".env file not found at: $envPath");
        }

        $content = file_get_contents($envPath);
        if ($content === false) {
            throw new Exception("Failed to read .env file");
        }

        // Split by lines (handle \n, \r\n, \r)
        $lines = preg_split('/\r\n|\r|\n/', $content);

        foreach ($lines as $line) {
            // Remove whitespace
            $line = trim($line);

            // Skip empty lines and comments
            if (empty($line) || $line[0] === '#') {
                continue;
            }

            // Find first = sign
            $equalPos = strpos($line, '=');
            if ($equalPos === false) {
                continue;
            }

            // Extract key and value
            $key = trim(substr($line, 0, $equalPos));
            $value = trim(substr($line, $equalPos + 1));

            // Skip if key is empty
            if (empty($key)) {
                continue;
            }

            // Remove surrounding quotes if present
            if (strlen($value) >= 2) {
                $firstChar = $value[0];
                $lastChar = $value[strlen($value) - 1];

                if (($firstChar === '"' && $lastChar === '"') ||
                    ($firstChar === "'" && $lastChar === "'")
                ) {
                    $value = substr($value, 1, -1);
                }
            }

            // Set in both $_ENV and putenv for maximum compatibility
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }

    public static function testConnection()
    {
        try {
            $conn = self::getConnection();
            return $conn !== null;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function closeConnection()
    {
        self::$connection = null;
    }
}
