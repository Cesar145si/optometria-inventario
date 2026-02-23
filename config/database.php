
<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'optometria-BD');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/* 
Aqui van a venir los parametros de conexion a mariadb 

Imagina que la base de datos es una bodega con candado.

database.php es la llave maestra. Tiene grabado el nombre de la bodega, la
dirección y la combinación del candado.

Cada vez que alguien en la aplicación necesita entrar a la bodega, va primero a
buscar esa llave en lugar de fabricar una copia propia. Si algún día cambias el
candado, solo actualizas esa llave y todos siguen entrando sin problema.
*/

