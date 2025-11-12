<?php
// 1. **CONFIGURACIÓN DE CREDENCIALES**
// Normalmente en AppServ el usuario es 'root' y la contraseña la que pusiste al instalar.
$servidor = "localhost"; // O 127.0.0.1
$usuario = "root";       // Reemplaza con tu usuario de MySQL
$password = "choHU7A0"; // <-- ¡CAMBIA ESTO!
$nombre_bd = "clinica"; // <-- (El nombre de la BD)

// 2. **ESTABLECER LA CONEXIÓN**
// Usamos la API 'mysqli' para conectar con el servidor MySQL
$conexion = new mysqli($servidor, $usuario, $password, $nombre_bd);

// 3. **VERIFICAR LA CONEXIÓN**
if ($conexion->connect_error) {
    // Si hay un error, el programa se detiene y muestra el mensaje.
    die("Error de Conexión a la Base de Datos: " . $conexion->connect_error);
}

// 4. **CONFIGURACIÓN ADICIONAL**
// Establecer el conjunto de caracteres a UTF-8 para evitar problemas con acentos y caracteres especiales.
$conexion->set_charset("utf8");

?>
