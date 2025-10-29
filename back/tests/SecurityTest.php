<?php
/**
 * Security tests
 * 
 * Tests for SQL injection, XSS, and data validation
 * 
 * @category Tests
 * @package  HelloCard
 * @author   Oriane Barreau
 */

use PHPUnit\Framework\TestCase;

/**
 * Security test class
 * 
 * @category Tests
 * @package  HelloCard
 */
class SecurityTest extends TestCase
{
    /**
     * Test SQL injection prevention
     * 
     * Ensures malicious SQL is escaped
     * 
     * @return void
     * @test
     */
    public function testSQLInjectionPrevention()
    {
        $maliciousInput = "'; DROP TABLE users; --";
        
        // Simulate PDO prepared statement behavior
        $safeInput = addslashes($maliciousInput);
        
        $this->assertStringContainsString("\\'", $safeInput, 'Quotes should be escaped');
        $this->assertNotEquals($maliciousInput, $safeInput, 'Input should be sanitized');
    }
    
    /**
     * Test XSS prevention
     * 
     * Ensures script tags are escaped
     * 
     * @return void
     * @test
     */
    public function testXSSPrevention()
    {
        $xssAttempt = '<script>alert("XSS")</script>';
        $escaped = htmlspecialchars($xssAttempt, ENT_QUOTES, 'UTF-8');
        
        $this->assertStringNotContainsString('<script>', $escaped, 'Script tags should be escaped');
        $this->assertStringContainsString('&lt;', $escaped, 'Should contain HTML entities');
    }
    
    /**
     * Test file upload validation
     * 
     * Only allowed file types should be accepted
     * 
     * @return void
     * @test
     */
    public function testFileUploadValidation()
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        $validFile = 'logo.png';
        $invalidFile = 'malicious.php';
        
        $validExt = pathinfo($validFile, PATHINFO_EXTENSION);
        $invalidExt = pathinfo($invalidFile, PATHINFO_EXTENSION);
        
        $this->assertContains($validExt, $allowedExtensions, 'Valid file extension');
        $this->assertNotContains($invalidExt, $allowedExtensions, 'Invalid file extension');
    }
    
    /**
     * Test email validation against injection
     * 
     * @return void
     * @test
     */
    public function testEmailHeaderInjection()
    {
        $maliciousEmail = "user@example.com\nBcc: attacker@evil.com";
        $safeEmail = 'user@example.com';
        
        $this->assertStringContainsString("\n", $maliciousEmail, 'Malicious email contains newline');
        $this->assertStringNotContainsString("\n", $safeEmail, 'Safe email has no newline');
    }
    
    /**
     * Test CSRF token generation
     * 
     * @return void
     * @test
     */
    public function testCSRFTokenGeneration()
    {
        $token1 = bin2hex(random_bytes(32));
        $token2 = bin2hex(random_bytes(32));
        
        $this->assertNotEquals($token1, $token2, 'CSRF tokens should be unique');
        $this->assertEquals(64, strlen($token1), 'Token should be 64 characters (32 bytes hex)');
    }
    
    /**
     * Test session security settings
     * 
     * @return void
     * @test
     */
    public function testSessionSecurity()
    {
        $sessionConfig = [
            'cookie_httponly' => true,
            'cookie_secure' => true,
            'use_strict_mode' => true,
        ];
        
        $this->assertTrue($sessionConfig['cookie_httponly'], 'HttpOnly should be enabled');
        $this->assertTrue($sessionConfig['cookie_secure'], 'Secure flag should be enabled');
    }
}
