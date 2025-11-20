<?php
session_start();
require_once("./model/conectar.php");
require_once("./model/usuario_model.php");

$conexion = conectar();
$model = new UsuarioModel($conexion);

$accion = $_GET['action'] ?? '';

switch ($accion) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            // Verificamos si el usuario existe
            $usuario = $model->loginUsuario($email, $password);

            if ($usuario && isset($usuario['id'])) {
                // Guardamos todos los datos del usuario en sesión
                $_SESSION['usuario'] = [
                    'id' => $usuario['id'],
                    'nombre' => $usuario['nombre'],
                    'email' => $usuario['email']
                ];
                header("Location: index.php");
                exit;
            } else {
                $error = "❌ Credenciales incorrectas o usuario no encontrado.";
                include("./view/login_view.php");
            }
        } else {
            include("./view/login_view.php");
        }
        break;

    case 'registro':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $ok = $model->registrarUsuario($nombre, $email, $password);

            if ($ok) {
                header("Location: index.php?controller=usuario&action=login");
                exit;
            } else {
                $error = "⚠️ Error al registrar el usuario. Puede que el email ya exista.";
                include("./view/registro_view.php");
            }
        } else {
            include("./view/registro_view.php");
        }
        break;

    case 'logout':
        session_destroy();
        header("Location: index.php");
        exit;

    default:
        include("./view/login_view.php");
        break;
}
?>