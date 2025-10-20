<?php

/**
 * @file database.php
 * @brief Database connection configuration for HelloCard
 * @details Centralizes database connection using PDO with prepared statements
 * @author HelloCard Team
 * @version 1.0
 */

/**
 * @class Database
 * @brief Handles database connection to MySQL via PDO
 * @details Provides secure connection with UTF-8 support and exception handling
 */
class Database
{

    // Database credentials for o2switch hosting
    /** @var string Database host */
    private $host = "localhost";

    /** @var string Database name on o2switch */
    private $database_name = "baor1819_hellocard";

    /** @var string MySQL username */
    private $username = "baor1819_hc_m4ster";

    /** @var string MySQL password - KEEP SECRET, never commit to Git */
    private $password = "monJoJodam<31!109";

    /** @var string Character encoding */
    private $charset = "utf8mb4";

    /** @var PDO|null Database connection object */
    public $conn;

    /**
     * @brief Establishes connection to MySQL database
     * @details Uses PDO with prepared statements for security against SQL injection
     * @return PDO|null Returns PDO connection object or null on failure
     * @throws PDOException if connection fails
     */
    public function getConnection()
    {

        // Reset connection
        $this->conn = null;

        try {
            // Create DSN (Data Source Name)
            $dsn = "mysql:host=" . $this->host .
                ";dbname=" . $this->database_name .
                ";charset=" . $this->charset;

            // PDO options for security and performance
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,    // Throw exceptions on errors
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Return associative arrays
                PDO::ATTR_EMULATE_PREPARES => false               // Use real prepared statements
            ];

            // Create PDO connection
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $exception) {
            // Log error for debugging (not shown to users)
            error_log("Database connection error: " . $exception->getMessage());

            // Return null on failure
            return null;
        }

        return $this->conn;
    }

    /**
     * @brief Tests if database connection is successful
     * @return bool True if connection works, false otherwise
     */
    public function testConnection()
    {
        $conn = $this->getConnection();
        return $conn !== null;
    }
}
