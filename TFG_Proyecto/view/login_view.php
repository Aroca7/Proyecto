<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Cursos Online</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="cabecera">
        <a href="index.php" class="logo">🎓 MasterCode</a>
        <nav class="nav">
            <a href="index.php">Inicio</a>
            <a href="index.php?controller=usuario&action=registro" class="btn-sesion">Registrarse</a>
        </nav>
    </header>

    <main>
        <section class="encabezado">
            <h1>Iniciar Sesión</h1>
            <p>Accede a tu cuenta para gestionar tus cursos</p>
        </section>

        <section class="contenedor-formulario">
            <?php if (isset($error)) { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>

            <form method="POST" action="index.php?controller=usuario&action=login" class="formulario">
                
                <div class="campo-formulario">
                <label>Email:</label>
                <input type="email" name="email" required>
                </div>

                <div class="campo-formulario">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
                </div>

                <button type="submit" class="boton">Entrar</button>
            </form>
        </section>
    </main>

    <footer class="pie">
        <p>© <?php echo date('Y'); ?> MasterCode | Desarrollado por [Adrián Aroca Sánchez]</p>
    </footer>
</body>
</html>