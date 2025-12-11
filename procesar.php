<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>
    <h1>Registro Exitoso</h1>
    <?php
        // Recibir datos del formulario
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
        $correo = isset($_POST['correo']) ? $_POST['correo'] : '';
        $asunto = isset($_POST['asunto']) ? $_POST['asunto'] : '';
        $mensaje = isset($_POST['mensaje']) ? $_POST['mensaje'] : '';

        // Mostrar datos
        echo "<p>Nombre:" . $nombre . "</p>";
        echo "<p>Correo: " . $correo . "</p>";
        echo "<p>Asunto: " . $asunto . "</p>";
        echo "<p>Mensaje: " . $mensaje . "</p>";
    ?>
</body>
</html>