<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Proyecto Escolar con AppServ</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

    <?php include 'conexion.php'; ?>

    <header>
        <h1>Bienvenido a Mi Proyecto Web Escolar</h1>
        <p>¡AppServ y PHP están funcionando!</p>
    </header>

    <main>
        <h2>Estado de la Base de Datos</h2>
        <?php
        // Verificamos si la variable $conexion fue creada exitosamente en conexion.php
        if (isset($conexion) && !$conexion->connect_error) {
            echo "<p style='color: green; font-weight: bold;'>✅ Conexión con la BD '{$clinica}' establecida correctamente.</p>";

            // Ejemplo: Ejecutar una consulta simple para demostrar que funciona
            // La base de datos debe tener al menos una tabla, por ejemplo, 'usuarios'.
            // Puedes modificar esta consulta.
            $sql = "SELECT COUNT(*) AS total FROM usuarios"; 
            $resultado = $conexion->query($sql);

            if ($resultado) {
                $fila = $resultado->fetch_assoc();
                echo "<p>Total de registros en la tabla 'usuarios': **{$fila['total']}**</p>";
            } else {
                echo "<p>⚠️ No se pudo ejecutar la consulta. ¿Existe la tabla 'usuarios'?</p>";
            }

            // Es buena práctica cerrar la conexión al final de la página
            $conexion->close();
        } else {
            echo "<p style='color: red; font-weight: bold;'>❌ ¡Error! Revisa tu archivo 'conexion.php'.</p>";
        }
        ?>
        
        <p>Ahora puedes empezar a agregar formularios, lógica y diseño.</p>
    </main>

    <footer>
        <p>&copy; 2025 Proyecto Escolar</p>
    </footer>

    <script src="js/scripts.js"></script>
</body>
</html>
