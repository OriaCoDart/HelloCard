<?php
// Test the new Database class

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Load the Database class
require_once __DIR__ . '/../app/Services/Database.php';

try {
    // Test the singleton connection
    $pdo = Database::getConnection();
    echo "✅ Database class connection successful!<br>";

    // Test that we get the same instance (Singleton behavior)
    $pdo2 = Database::getConnection();
    if ($pdo === $pdo2) {
        echo "✅ Singleton pattern working - same instance returned<br>";
    }

    // Test database query
    $stmt = $pdo->query("SELECT first_name, last_name, email FROM user_account LIMIT 3");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo htmlspecialchars($row['first_name']) . " "
            . htmlspecialchars($row['last_name'])
            . " (" . htmlspecialchars($row['email']) . ")<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
