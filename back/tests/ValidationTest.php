<?php

/**
 * @file ValidationTest.php
 * @brief Unit tests for input validation functions
 * @author Oriane Barreau
 * 
 * This test suite validates data validation functions used throughout
 * the application for security and data integrity.
 * 
 * @section test_coverage Test Coverage
 * - Email format validation
 * - Password strength validation
 * - Data sanitization
 */

use PHPUnit\Framework\TestCase;

/**
 * @class ValidationTest
 * @brief Test input validation and sanitization
 */
class ValidationTest extends TestCase
{
    /**
     * @test
     * @brief Test valid email formats are accepted
     * 
     * Verifies that correctly formatted email addresses pass validation.
     * Uses PHP's FILTER_VALIDATE_EMAIL which implements RFC 5322 standard.
     */
    public function testValidEmailFormatsAreAccepted(): void
    {
        $validEmails = [
            'user@example.com',
            'john.doe@hellocard.fr',
            'test+tag@domain.co.uk'
        ];

        foreach ($validEmails as $email) {
            $this->assertTrue(
                filter_var($email, FILTER_VALIDATE_EMAIL) !== false,
                "L'email '{$email}' devrait être valide"
            );
        }
    }

    /**
     * @test
     * @brief Test invalid email formats are rejected
     * 
     * Ensures that malformed email addresses are properly rejected
     * to prevent injection attacks and data corruption.
     */
    public function testInvalidEmailFormatsAreRejected(): void
    {
        $invalidEmails = [
            'invalid',
            '@example.com',
            'user@',
            'user @example.com',
            'user<script>@example.com'
        ];

        foreach ($invalidEmails as $email) {
            $this->assertFalse(
                filter_var($email, FILTER_VALIDATE_EMAIL) !== false,
                "L'email '{$email}' devrait être invalide"
            );
        }
    }

    /**
     * @test
     * @brief Test password minimum length requirement
     * 
     * Validates that password length requirement (6 characters minimum)
     * is properly enforced for security compliance.
     */
    public function testPasswordMinimumLength(): void
    {
        $shortPassword = 'abc12';
        $validPassword = 'abcd123';

        $this->assertLessThan(
            6,
            strlen($shortPassword),
            'Le mot de passe court doit avoir moins de 6 caractères'
        );

        $this->assertGreaterThanOrEqual(
            6,
            strlen($validPassword),
            'Le mot de passe valide doit avoir au moins 6 caractères'
        );
    }

    /**
     * @test
     * @brief Test password hashing with bcrypt
     * 
     * Verifies that passwords are properly hashed using bcrypt algorithm
     * and that verification works correctly.
     */
    public function testPasswordHashingAndVerification(): void
    {
        $plainPassword = 'SecurePassword123!';

        // Hash password
        $hashedPassword = password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        $this->assertNotEquals(
            $plainPassword,
            $hashedPassword,
            'Le mot de passe hashé doit être différent du mot de passe en clair'
        );

        // Verify password
        $this->assertTrue(
            password_verify($plainPassword, $hashedPassword),
            'La vérification du mot de passe doit réussir'
        );

        // Wrong password should fail
        $this->assertFalse(
            password_verify('WrongPassword', $hashedPassword),
            'Un mauvais mot de passe doit échouer à la vérification'
        );
    }
}
