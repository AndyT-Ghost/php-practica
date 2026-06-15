<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Miranda+Sans:ital,wght@0,400..700;1,400..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
    <title>Landing Page</title>
</head>
    <body>
        <h1>Pagina Educativa</h1>
        <header>
            <div class="container_header">
                <div class="logo">
                    <a href="#">
                        <img src="/assets/images/Logo/robot-code.svg" alt="">
                    </a>
                </div>
                <div class="menu">
                    <nav>
                        <ul>
                            <li><a href="Index.php?seccion=Inicio">Inicio</a></li>
                            <li><a href="Sobre.php?seccion=Sobre">Sobre</a></li>
                            <li><a href="Servicios.php?seccion=Servicios">Servicios</a></li>
                            <li><a href="Obras.php?seccion=Obras">Obras</a></li>
                            <li><a href="Contactos.php?seccion=Contactos">Contactos</a></li>                        
                        </ul>
                    </nav>
                </div>
            </div>
        </header>
        <main>
            <form method="POST" action="Registro.php">
                <fieldset>
                    <legend>Formulario de Registro</legend>
                    <div>
                        <label>Nombre</label><br>
                        <input type="text" name="nombre"><br><br>
                        <label>Correo</label><br>
                        <input type="email" name="correo"><br><br>
                        <label>Asunto</label><br>
                        <textarea name="mensaje"></textarea><br>
                        <button type="submit">Registrar</button>
                    </div>
                </fieldset>
            </form>            
        </main>
    </body>
</html>