<?php 
    $seccion = $_GET["seccion"] ?? "No definido";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $seccion ?></title>
</head>
    <body>
        <h1><strong>Esta es la seccion: </strong><?= $seccion ?></h1>
        
        <a href="Index.php">Volver</a>
    </body>
</html>