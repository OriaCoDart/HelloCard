<?php
// ======================================================
// Database service for HelloCard
// Centralizes PDO connection using Singleton pattern
// ======================================================

/**
 * Database connection service
 * Uses Singleton pattern to ensure one connection per request
 */
class Database
{

    // Single PDO instance for the entire application
    private static $instance = null;

    /**
     * Get database connection instance
     * Creates connection on first call, reuses it afterwards
     */
    public static function getConnection()
    {
        // Create connection only if it doesn't exist yet
        if (self::$instance === null) {
            // Load database configuration
            require_once __DIR__ . '/../../config/database.php';

            // Build DSN (Data Source Name) for MySQL
            $dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";

            try {
                // Create PDO connection with error handling
                self::$instance = new PDO($dsn, $db_user, $db_password, $db_options);
            } catch (PDOException $e) {
                // Log error and throw exception
                error_log("Database connection failed: " . $e->getMessage());
                throw new Exception("Database connection failed");
            }
        }

        return self::$instance;
    }

    // Prevent direct instantiation (Singleton pattern)
    private function __construct() {}
    private function __clone() {}
}
