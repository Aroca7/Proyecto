<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$esta_inscrito = isset($esta_inscrito) ? (bool)$esta_inscrito : false;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($curso['titulo']); ?> - Cursos Online</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- === CABECERA === -->
    <header class="cabecera">
        <a href="index.php" class="logo">🎓 MasterCode</a>

        <nav class="nav">
            <a href="index.php">Inicio</a>
            <?php if (isset($_SESSION['usuario'])) { ?>
                <a href="index.php?controller=inscripcion&action=mis_cursos">Mis Cursos</a>
                <span class="usuario">👤 <?php echo $_SESSION['usuario']['nombre']; ?></span>
                <a href="index.php?controller=usuario&action=logout" class="btn-sesion">Cerrar sesión</a>
            <?php } else { ?>
                <a href="index.php?controller=usuario&action=login" class="btn-sesion">Iniciar sesión</a>
            <?php } ?>
        </nav>
    </header>

    <!-- === CONTENIDO PRINCIPAL === -->
    <main>
        <section class="contenedor-cursos">
            <div class="tarjeta-curso detalle-tarjeta">
                
                <!-- Botón volver dentro del cuadro -->
                <div class="volver-container">
                    <a href="index.php" class="volver">&larr; Volver al catálogo</a>
                </div>

                <div class="imagen-curso">
                    <img src="./imagenes/<?php echo htmlspecialchars($curso['imagen']); ?>" alt="<?php echo htmlspecialchars($curso['titulo']); ?>">
                </div>

                <div class="info-curso">
                    <div class="descripcion-curso">
                <h3>Sobre este curso</h3>
                <p><?php echo nl2br(htmlspecialchars($curso['descripcion'])); ?></p>
                <!--<p class="descripcion-curso"><?php //echo htmlspecialchars($curso['descripcion']); ?></p> -->
                <ul class="detalles-extra">
                    <li>⏰ Duración: <strong><?php echo htmlspecialchars($curso['duracion']); ?></strong></li>
                    <li>👨‍🏫 Profesor: <strong><?php echo htmlspecialchars($curso['profesor']); ?></strong></li>
                    <li>📘 Nivel: <strong>Principiante / Intermedio</strong></li>
                    <li>💡 Última actualización: <strong><?php echo date('F Y'); ?></strong></li>
                </ul>
            </div>

                    <?php if (isset($_SESSION['usuario']) && $esta_inscrito) { ?>
                        <?php if (!empty($curso['enlace'])) { ?>
                            <a href="<?php echo htmlspecialchars($curso['enlace']); ?>" target="_blank" class="boton acceder">
                                Ir al curso
                            </a>
                        <?php } else { ?>
                            <p><em>Proximamente disponible.</em></p>
                        <?php } ?>
                    <?php } else { ?>
                        <a href="index.php?controller=inscripcion&action=inscribir&id=<?php echo (int)$curso['id']; ?>" class="boton">
                            Inscribirse al curso
                        </a>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

    <!-- === PIE DE PÁGINA === -->
    <footer class="pie">
        <p>© <?php echo date('Y'); ?> MasterCode | Desarrollado por [Adrián Aroca Sánchez]</p>
    </footer>
</body>
</html>