<?php

/**
 * @file Database.php
 * @brief Database connection using environment variables
 * @details Singleton pattern with PDO and dotenv for security
 * @author Oriane Barreau
 * @version 2.0
 * @date 2024-10-14
 */

// Load Composer autoload (if not already loaded)
if (file_exists(__DIR__ . '/../../vendor/autoload.php')) {
    require_once __DIR__ . '/../../vendor/autoload.php';
}

// Load environment variables from .env file
$dotenvPath = __DIR__ . '/../..';
if (file_exists($dotenvPath . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable($dotenvPath);
    $dotenv->load();
}

/**
 * @class Database
 * @brief Handles secure database connection to MySQL via PDO
 * @details Implements Singleton pattern to ensure single connection throughout app lifecycle
 */
class Database
{
    /**
     * @var PDO|null $instance Singleton instance of database connection
     */
    private static $instance = null;

    /**
     * @brief Private constructor to prevent direct instantiation (Singleton)
     * @details Constructor is private to enforce use of getConnection() method
     */
    private function __construct() {}

    /**
     * @brief Get database connection instance (Singleton pattern)
     * @details Creates new PDO connection on first call, returns same instance on subsequent calls
     * @return PDO Database connection object
     * @throws Exception If connection fails or credentials are invalid
     */
    public static function getConnection()
    {
        if (self::$instance === null) {
            try {
                // Retrieve database credentials from environment variables
                $host = $_ENV['DB_HOST'] ?? 'localhost';
                $dbname = $_ENV['DB_NAME'] ?? 'baor1819_hellocard';
                $username = $_ENV['DB_USER'] ?? 'baor1819_hc_m4ster';
                $password = $_ENV['DB_PASSWORD'] ?? 'monJoJodam<31!109'; // Fallback for compatibility
                $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

                // Build DSN (Data Source Name) string
                $dsn = "mysql:host={$host};dbname={$dbname};charset={$charset}";

                // Configure PDO options for security and performance
                $options = [
                    // Throw exceptions on database errors
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    // Return associative arrays by default
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                    // Disable emulated prepared statements (use real prepared statements)
                    PDO::ATTR_EMULATE_PREPARES => false,

                    // Disable persistent connections
                    PDO::ATTR_PERSISTENT => false
                ];

                // Establish PDO connection
                self::$instance = new PDO($dsn, $username, $password, $options);
            } catch (PDOException $e) {
                // Log error securely (never display to end user)
                error_log("Database connection error: " . $e->getMessage());

                // Throw appropriate exception based on debug mode
                if (isset($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
                    throw new Exception("DB Error: " . $e->getMessage());
                } else {
                    throw new Exception("Database connection failed");
                }
            }
        }

        return self::$instance;
    }

    /**
     * @brief Test if database connection is successful
     * @details Attempts to establish connection and returns boolean result
     * @return bool True if connection successful, false otherwise
     */
    public static function testConnection()
    {
        try {
            $pdo = self::getConnection();
            return $pdo !== null;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * @brief Prevent cloning of singleton instance
     * @details Private clone method to maintain singleton integrity
     */
    private function __clone() {}

    /**
     * @brief Prevent unserialization of singleton instance
     * @details Throws exception if someone tries to unserialize the singleton
     * @throws Exception Always throws exception to prevent unserialization
     */
    public function __wakeup()
    {
        throw new Exception("Cannot unserialize singleton");
    }
}
