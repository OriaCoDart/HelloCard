<?php
// Test des chemins
echo "Test des chemins depuis api/auth/\n\n";

$database_path = __DIR__ . '/../../config/database.php';
$jwt_path = __DIR__ . '/../../app/Services/JWTService.php';

echo "Chemin database.php: " . $database_path . "\n";
echo "Existe ? " . (file_exists($database_path) ? "OUI ✅" : "NON ❌") . "\n\n";

echo "Chemin JWTService.php: " . $jwt_path . "\n";
echo "Existe ? " . (file_exists($jwt_path) ? "OUI ✅" : "NON ❌") . "\n\n";

if (file_exists($database_path)) {
    echo "Contenu database.php accessible ✅\n";
} else {
    echo "database.php INTROUVABLE ❌\n";
}

if (file_exists($jwt_path)) {
    echo "JWTService.php accessible ✅\n";
} else {
    echo "JWTService.php INTROUVABLE ❌\n";
}
