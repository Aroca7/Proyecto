<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Cursos - Cursos Online</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="cabecera">
        <a href="index.php" class="logo">🎓 MasterCode</a>

        <nav class="nav">
            <a href="index.php">Inicio</a>
            <a href="index.php?controller=inscripcion&action=mis_cursos">Mis Cursos</a>
            <span class="usuario">👤 <?php echo $_SESSION['usuario']['nombre']; ?></span>
            <a href="index.php?controller=usuario&action=logout" class="btn-sesion">Cerrar sesión</a>
        </nav>
    </header>

    <main>
        <section class="encabezado">
            <h1>Mis Cursos</h1>
            <p>Aquí puedes ver los cursos en los que estás inscrito</p>
        </section>

        <section class="contenedor-cursos">
            <?php if ($cursos->num_rows > 0) { ?>
                <?php while ($curso = $cursos->fetch_assoc()) { ?>
                    <div class="tarjeta-curso">
                        <h3><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                        <p><strong>Duración:</strong> <?php echo htmlspecialchars($curso['duracion']); ?></p>
                        <p><strong>Profesor:</strong> <?php echo htmlspecialchars($curso['profesor']); ?></p>

                        <?php if (!empty($curso['enlace'])) { ?>
                            <a href="<?php echo htmlspecialchars($curso['enlace']); ?>" target="_blank" class="boton acceder">
                                Ir al curso
                            </a>
                        <?php } ?>

                        <a href="index.php?controller=inscripcion&action=eliminar&id=<?php echo (int)$curso['id']; ?>"
                           class="boton eliminar"
                           onclick="return confirm('¿Estás seguro de que deseas darte de baja de este curso?');">
                           Darse de baja
                        </a>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No estás inscrito en ningún curso.</p>
            <?php } ?>
        </section>
    </main>

    <footer class="pie">
        <p>© <?php echo date('Y'); ?> MasterCode | Desarrollado por [Adrián Aroca Sánchez]</p>
    </footer>
</body>
</html>