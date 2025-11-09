<?php
/**
 * @file Database.php
 * @brief Database connection management using Singleton pattern
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Implements Singleton pattern for database connection management.
 * Uses PDO with prepared statements for security.
 * Connection parameters are loaded from environment variables.
 */

class Database {
    /**
     * @var Database|null Singleton instance
     */
    private static $instance = null;
    
    /**
     * @var PDO Database connection object
     */
    private $connection;
    
    /**
     * @var string Database host
     */
    private $host;
    
    /**
     * @var string Database name
     */
    private $dbname;
    
    /**
     * @var string Database username
     */
    private $username;
    
    /**
     * @var string Database password
     */
    private $password;
    
    /**
     * @brief Private constructor to prevent direct instantiation
     * @details Loads configuration from environment and establishes connection
     */
    private function __construct() {
        $this->host = $_ENV['DB_HOST'] ?? 'localhost';
        $this->dbname = $_ENV['DB_NAME'] ?? 'baor1819_hellocard';
        $this->username = $_ENV['DB_USER'] ?? 'baor1819_hellocard';
        $this->password = $_ENV['DB_PASSWORD'] ?? '';
        
        $this->connect();
    }
    
    /**
     * @brief Get singleton instance
     * @return Database The singleton instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * @brief Establish database connection
     * @throws Exception If connection fails
     */
    private function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false
            ];
            
            $this->connection = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection error");
        }
    }
    
    /**
     * @brief Get PDO connection object
     * @return PDO The database connection
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * @brief Prevent cloning of singleton instance
     */
    private function __clone() {}
    
    /**
     * @brief Prevent unserialization of singleton instance
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
