<?php
// Test de login con debug completo
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Test de Login - Debug</h1>";

// 1. Test de configuración
echo "<h2>1. Configuración:</h2>";
try {
    require_once '../config/database.php';
    echo "✅ Config cargado<br>";
    echo "Host: $host<br>";
    echo "Database: $dbname<br>";
    echo "Username: $username<br>";
    echo "Password: " . (empty($password_db) ? '(vacía)' : '***') . "<br>";
} catch (Exception $e) {
    echo "❌ Error cargando config: " . $e->getMessage() . "<br>";
    die();
}

// 2. Test de conexión
echo "<h2>2. Test de Conexión:</h2>";
try {
    $pdo = getDatabaseConnection();
    echo "✅ Conexión exitosa<br>";
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
    die();
}

// 3. Test de tabla usuarios
echo "<h2>3. Test de Tabla Usuarios:</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM usuarios");
    $result = $stmt->fetch();
    echo "✅ Total usuarios: " . $result['total'] . "<br>";
} catch (Exception $e) {
    echo "❌ Error consultando usuarios: " . $e->getMessage() . "<br>";
    die();
}

// 4. Test de usuario admin
echo "<h2>4. Test de Usuario Admin:</h2>";
try {
    $stmt = $pdo->prepare("
        SELECT u.id_usuario, u.nombre, u.apellido, u.email, u.password, u.telefono, u.activo, 
               u.id_tipo_usuario, t.nombre_tipo as rol, c.id_cliente
        FROM usuarios u
        JOIN tipo_usuario t ON u.id_tipo_usuario = t.id_tipo_usuario
        LEFT JOIN clientes c ON u.id_usuario = c.id_usuario
        WHERE u.email = ? AND u.activo = 1
    ");
    
    $stmt->execute(['admin@computec.com']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "✅ Usuario encontrado:<br>";
        echo "- ID: " . $user['id_usuario'] . "<br>";
        echo "- Nombre: " . $user['nombre'] . " " . $user['apellido'] . "<br>";
        echo "- Email: " . $user['email'] . "<br>";
        echo "- Rol: " . $user['rol'] . "<br>";
        echo "- Activo: " . ($user['activo'] ? 'Sí' : 'No') . "<br>";
        echo "- Password hash: " . substr($user['password'], 0, 20) . "...<br>";
        
        // Test de verificación de password
        echo "<h3>Test de Password:</h3>";
        $password_test = 'admin123';
        if (password_verify($password_test, $user['password'])) {
            echo "✅ Password 'admin123' es correcto<br>";
        } else {
            echo "❌ Password 'admin123' NO coincide<br>";
            echo "Intentando comparación directa...<br>";
            if ($user['password'] === $password_test) {
                echo "⚠️ Password está sin hashear (texto plano)<br>";
            }
        }
    } else {
        echo "❌ Usuario admin@computec.com no encontrado<br>";
        
        // Buscar cualquier usuario
        $stmt = $pdo->query("SELECT email FROM usuarios LIMIT 5");
        $usuarios = $stmt->fetchAll();
        echo "Usuarios disponibles:<br>";
        foreach ($usuarios as $u) {
            echo "- " . $u['email'] . "<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<p><strong>Si todo está en verde (✅), el problema está en el archivo login.php</strong></p>";
echo "<p><a href='../login.html'>← Volver al login</a></p>";
?>
