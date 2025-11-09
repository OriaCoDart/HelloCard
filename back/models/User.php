<?php
/**
 * @file User.php
 * @brief User model for database operations
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Handles all user-related database operations using prepared statements.
 * Implements CRUD operations for user_account table.
 * Uses PDO for SQL injection prevention.
 */

require_once __DIR__ . '/../config/Database.php';

class User {
    /**
     * @var PDO Database connection
     */
    private $db;
    
    /**
     * @var string Table name
     */
    private $table = 'user_account';
    
    /**
     * @brief Constructor - Initialize database connection
     */
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * @brief Check if email already exists
     * @param string $email Email address to check
     * @return bool True if email exists, false otherwise
     */
    public function emailExists($email) {
        $stmt = $this->db->prepare(
            "SELECT id_user FROM {$this->table} WHERE email = :email"
        );
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * @brief Find user by email address
     * @param string $email Email address
     * @return array|false User data or false if not found
     */
    public function findByEmail($email) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE email = :email"
        );
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }
    
    /**
     * @brief Find user by ID
     * @param int $id User ID
     * @return array|false User data or false if not found
     */
    public function findById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id_user = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * @brief Create new user account
     * @param array $data User data (email, password, first_name, last_name, etc.)
     * @return int New user ID
     */
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO {$this->table} 
            (email, password, first_name, last_name, phone, id_role, gdpr_consent, consent_date)
            VALUES 
            (:email, :password, :first_name, :last_name, :phone, :id_role, :gdpr_consent, :consent_date)
        ");
        
        $stmt->execute([
            'email' => $data['email'],
            'password' => $data['password'],
            'first_name' => $data['first_name'] ?? '',
            'last_name' => $data['last_name'] ?? '',
            'phone' => $data['phone'] ?? null,
            'id_role' => $data['id_role'] ?? 2,
            'gdpr_consent' => $data['gdpr_consent'] ? 1 : 0,
            'consent_date' => $data['consent_date'] ?? null
        ]);
        
        return $this->db->lastInsertId();
    }
    
    /**
     * @brief Update user information
     * @param int $id User ID
     * @param array $data Updated user data
     * @return bool True on success
     */
    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE {$this->table} 
            SET first_name = :first_name, 
                last_name = :last_name,
                phone = :phone
            WHERE id_user = :id
        ");
        
        return $stmt->execute([
            'id' => $id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'phone' => $data['phone'] ?? null
        ]);
    }
    
    /**
     * @brief Update last login timestamp
     * @param int $id User ID
     * @return bool True on success
     */
    public function updateLastLogin($id) {
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} SET last_login = NOW() WHERE id_user = :id"
        );
        return $stmt->execute(['id' => $id]);
    }
    
    /**
     * @brief Delete user account
     * @param int $id User ID
     * @return bool True on success
     */
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id_user = :id"
        );
        return $stmt->execute(['id' => $id]);
    }
}
