<?php
// back/test_query.php
// Test database connection with config array

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config.php";

try {
    $dsn = "mysql:host=" . $config['db']['host'] .
        ";dbname=" . $config['db']['name'] .
        ";charset=" . $config['db']['charset'];

    $pdo = new PDO($dsn, $config['db']['user'], $config['db']['password']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✅ Connection to database successful!<br>";

    $stmt = $pdo->query("SELECT first_name, last_name, email FROM user_account LIMIT 5");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo htmlspecialchars($row['first_name']) . " "
            . htmlspecialchars($row['last_name'])
            . " (" . htmlspecialchars($row['email']) . ")<br>";
    }
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
