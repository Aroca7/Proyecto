<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="cabecera">
        <a href="index.php" class="logo">🎓 MasterCode</a>
        <nav class="nav">
            <a href="index.php">Inicio</a>
            <a href="index.php?controller=contacto&action=email">Contacto</a>
        </nav>
    </header>

    <main>
    <section class="contacto-titulo" style="text-align:center; margin-bottom:20px;">
        <h1>📧 Contacta con nosotros</h1>
        <p>Rellena el siguiente formulario para ponerte en contacto:</p>
    </section>

    <section class="contacto-contenedor">
        <form action="index.php?controller=contacto&action=email" method="POST">
            <label>Nombre:</label><br>
            <input type="text" name="nombre" required><br>

            <label>Email:</label><br>
            <input type="email" name="email" required><br>

            <label>Asunto:</label><br>
            <input type="text" name="asunto" required><br>

            <label>Mensaje:</label><br>
            <textarea name="mensaje" rows="5" required></textarea><br>

            <input type="submit" name="enviar" value="Enviar mensaje" class="boton">
        </form>
    </section>
</main>

    <footer class="pie">
        <p>© 2025 MasterCode | Desarrollado por [Adrián Aroca Sánchez]</p>
    </footer>
</body>
</html>