<?php
// Iniciar sesión si no está iniciada (para mostrar menú dinámico)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cursos Online - Catálogo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <!-- === CABECERA === -->
    <header class="cabecera">
        <a href="index.php" class="logo">🎓 MasterCode</a>

        <nav class="nav">
            <a href="index.php">Inicio</a>
            <a href="index.php?controller=contacto&action=email">Contacto</a>
            <?php if (isset($_SESSION['usuario'])) { ?>
                <a href="index.php?controller=inscripcion&action=mis_cursos">Mis Cursos</a>
                <span class="usuario">👤 <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?></span>
                <a href="index.php?controller=usuario&action=logout" class="btn-sesion">Cerrar sesión</a>
            <?php } else { ?>
                <a href="index.php?controller=usuario&action=login" class="btn-sesion">Iniciar sesión</a>
            <?php } ?>
        </nav>
    </header>

    <!-- === CONTENIDO PRINCIPAL === -->
    <main>
        <section class="encabezado">
            <h1>Catálogo de Cursos</h1>
            <p>Explora nuestra selección de cursos y aprende a tu propio ritmo</p>
        </section>

        <!-- === BARRA DE BÚSQUEDA === -->
        <section class="buscador">
            <form method="get" action="index.php">
                <input type="hidden" name="controller" value="curso">
                <input type="hidden" name="action" value="buscar">
                <input type="text" name="q" placeholder="Buscar cursos o profesores..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button type="submit">🔍 Buscar</button>
            </form>
        </section>

        <!-- === LISTADO DE CURSOS === -->
        <section class="contenedor-cursos">
            <?php if ($cursos && $cursos->num_rows > 0) { ?>
                <?php while ($curso = $cursos->fetch_assoc()) { ?>
                    <div class="tarjeta-curso">
                        <img src="./imagenes/<?php echo htmlspecialchars($curso['imagen']); ?>" alt="<?php echo htmlspecialchars($curso['titulo']); ?>">
                        <h3><?php echo htmlspecialchars($curso['titulo']); ?></h3>
                        <p><strong>Duración:</strong> <?php echo htmlspecialchars($curso['duracion']); ?></p>
                        <p><strong>Profesor:</strong> <?php echo htmlspecialchars($curso['profesor'] ?? 'No asignado'); ?></p>
                         <?php if (isset($_SESSION['usuario'])) { 
                        $esFavorito = !empty($curso['es_favorito']); ?>
                        <a href="#" 
                        class="boton-favorito js-favorito <?php echo $esFavorito ? 'quitar' : ''; ?>" 
                        data-id="<?php echo $curso['id']; ?>" 
                        data-favorito="<?php echo $esFavorito ? 1 : 0; ?>">
                        <span class="icono-corazon"><?php echo $esFavorito ? '❤️' : '🤍'; ?></span>
                        <?php echo $esFavorito ? 'Quitar de favoritos' : 'Añadir a favoritos'; ?>
                        </a>
                        <?php } ?>
                        <a href="index.php?controller=curso&action=detalle&id=<?php echo $curso['id']; ?>" class="boton">
                            Ver detalles
                        </a>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p style="text-align:center;">No se encontraron cursos que coincidan con tu búsqueda.</p>
            <?php } ?>
        </section>
    </main>

    <!-- === PIE DE PÁGINA === -->
    <footer class="pie">
        <p>© <?php echo date('Y'); ?> MasterCode | Desarrollado por [Adrián Aroca Sánchez]</p>
    </footer>
    <script>
document.addEventListener('DOMContentLoaded', () => {
    const botonesFavorito = document.querySelectorAll('.js-favorito');

    botonesFavorito.forEach(boton => {
        boton.addEventListener('click', async (e) => {
            e.preventDefault();

            const cursoId = boton.dataset.id;
            const esFavorito = parseInt(boton.dataset.favorito);

            // Determina la acción correcta
            const accion = esFavorito ? 'quitar_favorito' : 'favorito';

            try {
                const response = await fetch(`index.php?controller=curso&action=${accion}&id=${cursoId}`, {
                    method: 'GET'
                });

                if (response.ok) {
                    // Actualiza el estado del botón
                    if (esFavorito) {
                        boton.dataset.favorito = 0;
                        boton.innerHTML = '<span class="icono-corazon">🤍</span> Añadir a favoritos';
                        boton.classList.remove('quitar');
                    } else {
                        boton.dataset.favorito = 1;
                        boton.innerHTML = '<span class="icono-corazon">❤️</span> Quitar de favoritos';
                        boton.classList.add('quitar');
                    }

                    // Animación “latido” del corazón
                    const corazon = boton.querySelector('.icono-corazon');
                    corazon.style.transform = 'scale(1.3)';
                    setTimeout(() => { corazon.style.transform = 'scale(1)'; }, 200);
                } else {
                    console.error('Error al actualizar favorito');
                }
            } catch (err) {
                console.error('Error de conexión', err);
            }
        });
    });
});
</script>
</body>
</html>