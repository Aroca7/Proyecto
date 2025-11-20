<?php
class UsuarioModel {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // 🧩 REGISTRO DE USUARIO
    public function registrarUsuario($nombre, $email, $password) {
        // Verificar si el email ya está registrado
        $check = $this->db->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            return false; // Email ya registrado
        }

        // Si no existe, registramos el usuario nuevo
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sss", $nombre, $email, $passwordHash);

        return $stmt->execute();
    }

    // 🔑 LOGIN DE USUARIO
    public function loginUsuario($email, $password) {
        $sql = "SELECT id, nombre, email, password FROM usuarios WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();

            // Verificar la contraseña
            if (password_verify($password, $usuario['password'])) {
                // No devolvemos el hash de la contraseña a la sesión por seguridad
                unset($usuario['password']);
                return $usuario; // Contiene id, nombre, email
            }
        }
        return false;
    }
}
?>