<?php
// Configuración general de la aplicación
define('APP_NAME', 'Inventario Optometría');
define('BASE_URL', 'http://localhost/optometria-inventario'); // Ajustado: sin /public porque tus vistas están en /src/views
define('TIMEZONE', 'America/Monterrey');
define('ENVIRONMENT', 'development');

// Zona horaria
date_default_timezone_set(TIMEZONE);

// Mostrar errores solo en entorno de desarrollo
if (ENVIRONMENT === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

/*
Configuración general de la aplicación que no tiene que ver con la base de datos.
Cosas como el nombre de la aplicación, la URL base del proyecto, la zona horaria, 
el modo de entorno (desarrollo o producción), y el nivel de reporte de errores.


El ini_set y error_reporting están activados porque ENVIRONMENT es development — 
cuando subas el proyecto al servidor de la universidad esos dos se apagan cambiando a production
 y los errores van a logs/ en lugar de mostrarse en pantalla.
*/