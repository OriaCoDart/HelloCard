<?php
require_once __DIR__ . "/config.php";

// Simple query to test the connection
$sql = "SELECT * FROM user_role";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>✅ Connected. Roles in database:</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "- " . htmlspecialchars($row['role_name']) . "<br>";
    }
} else {
    echo "⚠️ No roles found in table user_role.";
}
