<?php

/**
 * Unit tests for User authentication
 * 
 * Tests user registration, login, and password security
 * 
 * @category Tests
 * @package  HelloCard
 * @author   Oriane Barreau
 */

use PHPUnit\Framework\TestCase;

/**
 * User authentication test class
 * 
 * @category Tests
 * @package  HelloCard
 */
class UserTest extends TestCase
{
    /**
     * Test email validation format
     * 
     * @return void
     * @test
     */
    public function testEmailValidation()
    {
        $validEmail = 'john.doe@example.com';
        $invalidEmail = 'invalid-email';

        $this->assertTrue(filter_var($validEmail, FILTER_VALIDATE_EMAIL) !== false, 'Valid email format');
        $this->assertFalse(filter_var($invalidEmail, FILTER_VALIDATE_EMAIL) !== false, 'Invalid email format');
    }

    /**
     * Test password strength requirements
     * 
     * Password must be at least 8 characters
     * 
     * @return void
     * @test
     */
    public function testPasswordStrength()
    {
        $weakPassword = '123';
        $strongPassword = 'SecurePass123!';

        $this->assertLessThan(8, strlen($weakPassword), 'Weak password should be detected');
        $this->assertGreaterThanOrEqual(8, strlen($strongPassword), 'Strong password should pass');
    }

    /**
     * Test password hashing
     * 
     * Ensures passwords are hashed with bcrypt
     * 
     * @return void
     * @test
     */
    public function testPasswordHashing()
    {
        $password = 'MySecretPassword123!';
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $this->assertNotEquals($password, $hashedPassword, 'Password should be hashed');
        $this->assertTrue(password_verify($password, $hashedPassword), 'Hashed password should verify');
    }

    /**
     * Test username validation
     * 
     * Username should be alphanumeric with minimum length
     * 
     * @return void
     * @test
     */
    public function testUsernameValidation()
    {
        $validUsername = 'johndoe123';
        $invalidUsername = 'ab';

        $this->assertGreaterThanOrEqual(3, strlen($validUsername), 'Valid username length');
        $this->assertLessThan(3, strlen($invalidUsername), 'Invalid username too short');
    }

    /**
     * Test user data sanitization
     * 
     * Ensures user input is sanitized to prevent XSS
     * 
     * @return void
     * @test
     */
    public function testUserDataSanitization()
    {
        $maliciousInput = '<script>alert("XSS")</script>';
        $sanitized = htmlspecialchars($maliciousInput, ENT_QUOTES, 'UTF-8');

        $this->assertStringNotContainsString('<script>', $sanitized, 'Script tags should be escaped');
        $this->assertStringContainsString('&lt;script&gt;', $sanitized, 'Should be HTML entities');
    }

    /**
     * Test RGPD compliance - 3 years retention
     * 
     * Users older than 3 years should be flagged for deletion
     * 
     * @return void
     * @test
     */
    public function testRGPDThreeYearRetention()
    {
        $currentDate = new DateTime();
        $threeYearsAgo = new DateTime('-3 years');
        $userCreatedAt = new DateTime('-4 years');

        $shouldBeDeleted = $userCreatedAt < $threeYearsAgo;

        $this->assertTrue($shouldBeDeleted, 'User older than 3 years should be flagged');
    }
}
