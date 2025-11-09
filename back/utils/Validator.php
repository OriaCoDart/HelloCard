<?php
/**
 * @file Validator.php
 * @brief Input validation utility class
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Provides input validation methods for user registration and data integrity.
 * Implements security best practices for input sanitization.
 */

class Validator {
    /**
     * @brief Validate user registration data
     * @param array $data Registration data
     * @return array Array of validation errors (empty if valid)
     */
    public static function validateRegistration($data) {
        $errors = [];
        
        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }
        
        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 8) {
            $errors['password'] = 'Password must be at least 8 characters';
        } elseif (!preg_match('/[A-Z]/', $data['password'])) {
            $errors['password'] = 'Password must contain at least one uppercase letter';
        } elseif (!preg_match('/[0-9]/', $data['password'])) {
            $errors['password'] = 'Password must contain at least one number';
        }
        
        if (empty($data['first_name'])) {
            $errors['first_name'] = 'First name is required';
        }
        
        if (empty($data['last_name'])) {
            $errors['last_name'] = 'Last name is required';
        }
        
        if (!isset($data['gdpr_consent']) || $data['gdpr_consent'] !== true) {
            $errors['gdpr_consent'] = 'GDPR consent is required';
        }
        
        return $errors;
    }
    
    /**
     * @brief Validate email format
     * @param string $email Email address
     * @return bool True if valid, false otherwise
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * @brief Sanitize string input
     * @param string $input Input string
     * @return string Sanitized string
     */
    public static function sanitizeString($input) {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * @brief Validate phone number format
     * @param string $phone Phone number
     * @return bool True if valid format
     */
    public static function validatePhone($phone) {
        return preg_match('/^[\+]?[(]?[0-9]{1,4}[)]?[-\s\.]?[(]?[0-9]{1,4}[)]?[-\s\.]?[0-9]{1,9}$/', $phone);
    }
}
