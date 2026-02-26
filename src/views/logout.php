<?php
session_start();
//Elimina todas las variables de la sesión
$_SESSION = array();
//Destruye la sesión
session_destroy();
//Elimina las cookies de la sesión
if (ini_get("session.use_cookies")) {
   $params = session_get_cookie_params();
   setcookie(session_name(), '', time() - 42000,
       $params["path"], $params["domain"],
       $params["secure"], $params["httponly"]
   );
}
//Redirige a la página de inicio
header("Location: ../../public/");
exit;
?>