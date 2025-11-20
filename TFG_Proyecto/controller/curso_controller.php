<?php
require_once("./model/conectar.php");
require_once("./model/curso_model.php");
require_once("./model/inscripcion_model.php");

$conexion = conectar();
$model = new CursoModel($conexion);
$inscripcionModel = new InscripcionModel($conexion);

$accion = $_GET['action'] ?? 'listar';

switch ($accion) {

    case 'detalle':
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $curso = $model->obtenerCursoPorId($id);

            if ($curso) {
                // Evitar avisos y HTML fuera de lugar
                ob_start();

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $esta_inscrito = false;

                if (isset($_SESSION['usuario']['id'])) {
                    $usuario_id = (int) $_SESSION['usuario']['id'];
                    $esta_inscrito = $inscripcionModel->estaInscrito($usuario_id, $id);
                }

                ob_end_clean(); // limpia cualquier salida anterior

                include("./view/detalle_curso_view.php");
            } else {
                include("./view/error404.php");
            }
        } else {
            include("./view/error404.php");
        }
        break;

    case 'buscar':
        if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
            $termino = trim($_GET['q']);
            $cursos = $model->buscarCursos($termino);
        } else {
            $cursos = $model->obtenerCursos();
        }
        include("./view/cursos_view.php");
        break;

     case 'listar':
    default:
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (isset($_SESSION['usuario']['id'])) {
            $usuario_id = (int) $_SESSION['usuario']['id'];
            $cursos = $model->obtenerCursosConFavoritos($usuario_id);
        } else {
            $cursos = $model->obtenerCursos();
        }
        include("./view/cursos_view.php");
        break;

           case 'favorito':
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['usuario']['id']) && isset($_GET['id'])) {
            $usuario_id = (int) $_SESSION['usuario']['id'];
            $curso_id = (int) $_GET['id'];
            $model->agregarFavorito($usuario_id, $curso_id);
        }
        header("Location: index.php");
        exit;
        break;

    // === NUEVO: Quitar curso de favoritos ===
    case 'quitar_favorito':
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['usuario']['id']) && isset($_GET['id'])) {
            $usuario_id = (int) $_SESSION['usuario']['id'];
            $curso_id = (int) $_GET['id'];
            $model->eliminarFavorito($usuario_id, $curso_id);
        }
        header("Location: index.php");
        exit;
        break;
}
?>