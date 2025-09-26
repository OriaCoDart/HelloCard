<?php
// back/test_query.php
// Simple script to test database connection and run a sample query.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config.php";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Connexion réussie à la base de données !<br>";

    $stmt = $pdo->query("SELECT first_name, last_name, email FROM user_account LIMIT 5");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo htmlspecialchars($row['first_name']) . " "
            . htmlspecialchars($row['last_name'])
            . " (" . htmlspecialchars($row['email']) . ")<br>";
    }
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
