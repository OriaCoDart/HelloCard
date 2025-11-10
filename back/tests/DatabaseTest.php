<?php

/**
 * @file DatabaseTest.php
 * @brief Unit tests for database connection
 * @author Oriane Barreau
 * 
 * This test suite validates database connectivity and configuration.
 * Tests verify that the application can successfully connect to MySQL database
 * and that environment variables are properly loaded.
 * 
 * @section test_coverage Test Coverage
 * - Database connection establishment
 * - Environment variable loading
 * - PDO configuration verification
 */

use PHPUnit\Framework\TestCase;

/**
 * @class DatabaseTest
 * @brief Test database connectivity and configuration
 */
class DatabaseTest extends TestCase
{
    /**
     * @test
     * @brief Test environment variables are loaded
     * 
     * Verifies that required database credentials are present in environment.
     * Critical for application security and configuration management.
     */
    public function testEnvironmentVariablesLoaded(): void
    {
        // Load environment variables
        if (file_exists(__DIR__ . '/../.env')) {
            $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    list($key, $value) = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value);
                }
            }
        }

        $this->assertArrayHasKey('DB_HOST', $_ENV, 'DB_HOST doit être défini dans .env');
        $this->assertArrayHasKey('DB_NAME', $_ENV, 'DB_NAME doit être défini dans .env');
        $this->assertArrayHasKey('DB_USER', $_ENV, 'DB_USER doit être défini dans .env');
        $this->assertArrayHasKey('DB_PASSWORD', $_ENV, 'DB_PASSWORD doit être défini dans .env');
    }

    /**
     * @test
     * @brief Test database connection succeeds
     * 
     * Attempts to establish PDO connection to MySQL database.
     * Validates that credentials are correct and database is accessible.
     * 
     * @throws PDOException If connection fails
     */
    public function testDatabaseConnectionSucceeds(): void
    {
        $this->markTestSkipped('Production DB - test via serveur');
        // Load .env
        if (file_exists(__DIR__ . '/../.env')) {
            $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    list($key, $value) = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value);
                }
            }
        }

        try {
            $pdo = new PDO(
                "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'] . ";charset=utf8mb4",
                $_ENV['DB_USER'],
                $_ENV['DB_PASSWORD'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            $this->assertInstanceOf(PDO::class, $pdo, 'La connexion PDO doit être établie');
        } catch (PDOException $e) {
            $this->fail('Échec de connexion à la base de données: ' . $e->getMessage());
        }
    }

    /**
     * @test
     * @brief Test database has required tables
     * 
     * Verifies that essential tables exist in the database schema.
     * Tests user_account table as minimum requirement.
     */
    public function testDatabaseHasRequiredTables(): void
    {
        // Load .env
        $this->markTestSkipped('Production DB - test via serveur');
        if (file_exists(__DIR__ . '/../.env')) {
            $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
                    list($key, $value) = explode('=', $line, 2);
                    $_ENV[trim($key)] = trim($value);
                }
            }
        }

        $pdo = new PDO(
            "mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_NAME'] . ";charset=utf8mb4",
            $_ENV['DB_USER'],
            $_ENV['DB_PASSWORD'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->query("SHOW TABLES LIKE 'user_account'");
        $result = $stmt->fetch();

        $this->assertNotFalse($result, 'La table user_account doit exister');
    }
}
