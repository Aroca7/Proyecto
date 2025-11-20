<?php
// controller/inscripcion_controller.php
require_once("./model/conectar.php");
require_once("./model/inscripcion_model.php");

// Iniciar sesión si no está iniciada (necesario para identificar usuario)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conexion = conectar();
$model = new InscripcionModel($conexion);

$accion = $_GET['action'] ?? 'mis_cursos';

switch ($accion) {

    case 'inscribir':
        // Aceptar id por GET o POST (más robusto)
        $id_curso = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

        if ($id_curso <= 0) {
            header("Location: index.php?controller=curso&action=listar");
            exit;
        }

        if (!isset($_SESSION['usuario']['id'])) {
            // Redirigir al login si no está autenticado
            header("Location: index.php?controller=usuario&action=login");
            exit;
        }

        $id_usuario = intval($_SESSION['usuario']['id']);
        $ok = $model->inscribir($id_usuario, $id_curso);

        // Redirigir a vista adecuada
        if ($ok) {
            header("Location: index.php?controller=inscripcion&action=mis_cursos");
        } else {
            // Puedes añadir un ?error=... si quieres mostrar mensajes
            header("Location: index.php?controller=curso&action=detalle&id={$id_curso}&error=inscribir");
        }
        exit;
        break;

    case 'mis_cursos':
        if (!isset($_SESSION['usuario']['id'])) {
            header("Location: index.php?controller=usuario&action=login");
            exit;
        }
        $id_usuario = intval($_SESSION['usuario']['id']);
        $cursos = $model->obtenerCursosUsuario($id_usuario);
        include("./view/mis_cursos_view.php");
        break;

    case 'eliminar':
        // Eliminar inscripción: id por GET o POST
        $id_curso = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

        if ($id_curso <= 0) {
            header("Location: index.php?controller=inscripcion&action=mis_cursos");
            exit;
        }

        if (!isset($_SESSION['usuario']['id'])) {
            header("Location: index.php?controller=usuario&action=login");
            exit;
        }

        $id_usuario = intval($_SESSION['usuario']['id']);
        $model->eliminarInscripcion($id_usuario, $id_curso);

        header("Location: index.php?controller=inscripcion&action=mis_cursos");
        exit;
        break;

    default:
        // Acción no reconocida -> ir a mis_cursos o home
        header("Location: index.php");
        exit;
        break;
}