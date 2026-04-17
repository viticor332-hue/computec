<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Test 1: PHP funciona<br>";

echo "Test 2: Cargando config...<br>";
require_once '../config/database.php';
echo "Config cargado<br>";

echo "Test 3: Variables:<br>";
echo "Host: " . $host . "<br>";
echo "DB: " . $dbname . "<br>";
echo "User: " . $username . "<br>";

echo "Test 4: Intentando conexión...<br>";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password_db);
    echo "✅ CONEXIÓN EXITOSA!<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios");
    $count = $stmt->fetchColumn();
    echo "✅ Usuarios: " . $count . "<br>";
    
} catch (PDOException $e) {
    echo "❌ ERROR: " . $e->getMessage() . "<br>";
}
?>
