<?php
class InscripcionModel {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    // Registrar inscripción de un usuario en un curso
    public function inscribir($id_usuario, $id_curso) {
        // Validación previa
        if (empty($id_usuario) || empty($id_curso)) {
            error_log("⚠️ Error: id_usuario o id_curso vacíos en inscribir().");
            return false;
        }

        // Verificar si ya está inscrito (opcional pero recomendable)
        $check = $this->db->prepare("SELECT * FROM inscripciones WHERE id_usuario = ? AND id_curso = ?");
        $check->bind_param("ii", $id_usuario, $id_curso);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            // Ya está inscrito
            return true;
        }

        // Insertar la inscripción
        $sql = "INSERT INTO inscripciones (id_usuario, id_curso, fecha) VALUES (?, ?, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $id_usuario, $id_curso);

        if ($stmt->execute()) {
            return true;
        } else {
            error_log("❌ Error en inscribir(): " . $this->db->error);
            return false;
        }
    }

    // Obtener todos los cursos inscritos por un usuario
 public function obtenerCursosUsuario($id_usuario) {
    $sql = "SELECT c.id, c.titulo, c.duracion, c.enlace, p.nombre AS profesor
            FROM inscripciones i
            JOIN cursos c ON i.id_curso = c.id
            JOIN profesores p ON c.id_profesor = p.id
            WHERE i.id_usuario = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    return $stmt->get_result();
}
    public function eliminarInscripcion($id_usuario, $id_curso) {
    $sql = "DELETE FROM inscripciones WHERE id_usuario = ? AND id_curso = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("ii", $id_usuario, $id_curso);
    return $stmt->execute();
    }
    public function estaInscrito($usuario_id, $curso_id) {
    $sql = "SELECT id FROM inscripciones WHERE id_usuario = ? AND id_curso = ? LIMIT 1";
    $stmt = $this->db->prepare($sql);
    if (!$stmt) {
        // opcional: log de error
        return false;
    }
    $stmt->bind_param("ii", $usuario_id, $curso_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return ($result && $result->num_rows > 0);
}
}
?>