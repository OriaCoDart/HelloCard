<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/Services/Database.php';

try {
    $pdo = Database::getConnection();
    echo "✅ Database class works!<br>";

    $stmt = $pdo->query("SELECT first_name, last_name FROM user_account LIMIT 2");
    while ($row = $stmt->fetch()) {
        echo $row['first_name'] . " " . $row['last_name'] . "<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
