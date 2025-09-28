<?php

/**
 * @file User.php
 * @brief User model for HelloCard admin interface
 * @details Handles CRUD operations for user management with RGPD compliance
 */

/**
 * @class User
 * @brief User data access layer
 */
class User
{
    private $pdo;

    public function __construct()
    {
        require_once __DIR__ . '/../Services/Database.php';
        $this->pdo = Database::getConnection();
    }

    /**
     * @brief Get all users with their roles
     * @return array Users list with role information
     */
    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT u.id_user, u.first_name, u.last_name, u.email, 
                   u.date_created_at, r.role_name 
            FROM user_account u 
            LEFT JOIN user_role r ON u.id_role = r.id_role 
            ORDER BY u.date_created_at DESC
        ");
        return $stmt->fetchAll();
    }

    /**
     * @brief Get user statistics
     * @return array User counts by role
     */
    public function getStats()
    {
        $stmt = $this->pdo->query("
            SELECT 
                COUNT(*) as total,
                COUNT(CASE WHEN id_role = 1 THEN 1 END) as admins,
                COUNT(CASE WHEN id_role = 2 THEN 1 END) as users
            FROM user_account
        ");
        return $stmt->fetch();
    }

    /**
     * @brief RGPD compliant user deletion (anonymization)
     * @param int $id User ID to anonymize
     * @return bool Success status
     */
    public function anonymize($id)
    {
        $stmt = $this->pdo->prepare("
            UPDATE user_account 
            SET first_name = 'Utilisateur', 
                last_name = 'Supprimé', 
                email = CONCAT('deleted_', id_user, '@anonymized.com'),
                password = '',
                gdpr_consent = 0,
                consent_date = NULL
            WHERE id_user = ?
        ");
        return $stmt->execute([$id]);
    }
}
