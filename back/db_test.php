<?php
$host = "localhost";
$user = "root";
$pass = "root"; // mot de passe MAMP par défaut
$db   = "hellocard";

// Connexion
$conn = new mysqli($host, $user, $pass, $db);

// Vérifie la connexion
if ($conn->connect_error) {
    die("❌ Connexion échouée : " . $conn->connect_error);
}
echo "✅ Connexion réussie à la base '$db' !";

$conn->close();
