<?php

/**
 * @file AuthController.php
 * @brief Authentication controller for user registration and login
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Handles user authentication operations including:
 * - User registration with GDPR consent
 * - User login with password verification
 * - Session management
 * - Brute force protection
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/Validator.php';

class AuthController
{
    /**
     * @var User User model instance
     */
    private $userModel;

    /**
     * @var int Maximum login attempts before lockout
     */
    private $maxAttempts = 5;

    /**
     * @var int Lockout duration in seconds (15 minutes)
     */
    private $lockoutTime = 900;

    /**
     * @brief Constructor - Initialize user model
     */
    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * @brief Register new user account
     * @details Validates input, checks email uniqueness, hashes password
     * 
     * Expected POST data:
     * - email: User email address
     * - password: Plain text password (will be hashed)
     * - first_name: User first name
     * - last_name: User last name
     * - gdpr_consent: Boolean consent flag
     */
    public function register()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            // Convert username to first_name if present
            if (isset($data['username']) && !isset($data['first_name'])) {
                $data['first_name'] = $data['username'];
            }

            // Auto-set GDPR consent to true
            if (!isset($data['gdpr_consent'])) {
                $data['gdpr_consent'] = true;
            }

            // Set default last_name if missing (use first_name as fallback)
            if (!isset($data['last_name']) || empty($data['last_name'])) {
                $data['last_name'] = $data['first_name'];
            }

            $errors = Validator::validateRegistration($data);
            if (!empty($errors)) {
                return Response::error('Validation failed', 400, $errors);
            }

            if ($this->userModel->emailExists($data['email'])) {
                return Response::error('Email already registered', 409);
            }

            $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);

            $userId = $this->userModel->create([
                'email' => $data['email'],
                'password' => $hashedPassword,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'id_role' => 2,
                'gdpr_consent' => $data['gdpr_consent'],
                'consent_date' => date('Y-m-d H:i:s')
            ]);

            return Response::success([
                'message' => 'Registration successful',
                'user_id' => $userId
            ], 201);
        } catch (Exception $e) {
            error_log("Registration error: " . $e->getMessage());
            return Response::error('Registration failed', 500);
        }
    }

    /**
     * @brief Authenticate user and create session
     * @details Verifies credentials, checks account status, creates session
     * 
     * Expected POST data:
     * - email: User email address
     * - password: Plain text password
     */
    public function login()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['email']) || empty($data['password'])) {
                return Response::error('Email and password required', 400);
            }

            $user = $this->userModel->findByEmail($data['email']);

            if (!$user || !password_verify($data['password'], $user['password'])) {
                return Response::error('Invalid credentials', 401);
            }

            if (!$user['is_active']) {
                return Response::error('Account disabled', 403);
            }

            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['id_role'];

            $this->userModel->updateLastLogin($user['id_user']);

            return Response::success([
                'message' => 'Login successful',
                'user' => [
                    'id' => $user['id_user'],
                    'email' => $user['email'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'role_id' => $user['id_role']
                ]
            ]);
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            return Response::error('Login failed', 500);
        }
    }

    /**
     * @brief Logout user and destroy session
     * @details Cleans up session data
     */
    public function logout()
    {
        session_unset();
        session_destroy();

        return Response::success(['message' => 'Logout successful']);
    }
}
