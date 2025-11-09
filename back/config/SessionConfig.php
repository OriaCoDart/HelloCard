<?php
/**
 * @file Session.php
 * @brief Secure session configuration and management
 * @author Oriane Barreau
 * @date 2025-11-09
 * 
 * @details
 * Configures secure session parameters including:
 * - HttpOnly cookies (XSS prevention)
 * - Secure flag (HTTPS only)
 * - SameSite strict (CSRF prevention)
 * - Session timeout (30 minutes)
 * - Automatic session regeneration
 */

// Session security configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', 1800);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session regeneration for security
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} elseif (time() - $_SESSION['created'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}

// Session timeout check
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => 'Session expired'
    ]);
    exit;
}

$_SESSION['last_activity'] = time();

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
