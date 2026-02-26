<?php
require_once __DIR__ . '/../../config/database.php';
$password = '12345678';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE usuarios SET password_hash = :hash WHERE username = 'admin'");
$stmt->execute(['hash' => $hash]);

if ($stmt->rowCount() > 0) {
    echo "<h2 style='color:green;'>✅ Contraseña actualizada correctamente</h2>";
} else {
    echo "<h2 style='color:red;'>❌ No se encontró el usuario 'admin'</h2>";
    echo "<p>Verifica que el usuario exista en la tabla 'usuarios'.</p>";
}

?>