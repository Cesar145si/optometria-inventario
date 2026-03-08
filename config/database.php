<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'optometria_bd'); // nombre exacto de tu BD
define('DB_USER', 'root');
define('DB_PASS', '123456789');
define('DB_CHARSET', 'utf8mb4');

try {
    // Conexión con PDO (sin comillas invertidas en dbname)
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS
        );

    // Configurar PDO para lanzar excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

}
catch (PDOException $e) {
    die("❌ Error de conexión a la base de datos: " . $e->getMessage());
}


/*  Aqui van a venir los parametros de conexion a mariadb 
 
Imagina que la base de datos es una bodega con candado.
 
database.php es la llave maestra. Tiene grabado el nombre de la bodega, la dirección y la combinación del candado.
 
Cada vez que alguien en la aplicación necesita entrar a la bodega, va primero a buscar esa llave en lugar de fabricar una copia propia. Si algún día cambias el candado, solo actualizas esa llave y todos siguen entrando sin problema. */