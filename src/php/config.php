<?php
define('DB_SERVER', '192.168.1.7');
define('DB_USERNAME', 'admin'); // Cambia esto por tu usuario de DB
define('DB_PASSWORD', '');     // Cambia esto por tu contraseña de DB
define('DB_NAME', 'activos'); // Cambia esto por el nombre de tu DB

// Intentar conectar a la base de datos MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if($link === false){
    die("ERROR: No se pudo conectar a la base de datos. " . mysqli_connect_error());
}
?>