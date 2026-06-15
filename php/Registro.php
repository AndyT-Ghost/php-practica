<?php 
    $nombre = $_POST["nombre"] ?? "S/N";
    $correo = $_POST["correo"] ?? "S/N";
    $mensaje = $_POST["mensaje"] ?? "S/N";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos</title>
</head>
    <body>
        <h1>Datos de <strong><?= $nombre ?></strong></h1><br>
        <p><strong>Nombre: </strong> <?= $nombre ?></p>
        <p><strong>Correo: </strong> <?= $correo ?></p>
        <p><strong>Contraseña: </strong> <?= $mensaje ?></p><br>

        <a href="Index.php">Regresar</a>
    </body>
</html>