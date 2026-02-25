<?php
$password = '12345678';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>Copia este código y ejecútalo en tu SQL de phpMyAdmin:</h3>";
echo "<pre>";
echo "DELETE FROM usuarios WHERE username = 'admin';\n\n";
echo "INSERT INTO usuarios (username, password_hash, nombre_completo, rol_id, activo) \n";
echo "VALUES ('admin', '$hash', 'Administrador', 1, 1);";
echo "</pre>";
?>