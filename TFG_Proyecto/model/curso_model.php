<?php
class CursoModel {
    private $db;

    public function __construct($conexion) {
        $this->db = $conexion;
    }

    public function obtenerCursos() {
        $sql = "SELECT c.*, p.nombre AS profesor, p.especialidad 
                FROM cursos c
                JOIN profesores p ON c.id_profesor = p.id";
        return $this->db->query($sql);
    }

    public function obtenerCursoPorId($id) {
        $sql = "SELECT c.*, p.nombre AS profesor, p.especialidad 
                FROM cursos c
                JOIN profesores p ON c.id_profesor = p.id
                WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function buscarCursos($termino) {
        $like = "%" . $termino . "%";
        $sql = "SELECT c.id, c.titulo, c.duracion, c.imagen, p.nombre AS profesor
                FROM cursos c
                JOIN profesores p ON c.id_profesor = p.id
                WHERE c.titulo LIKE ? OR p.nombre LIKE ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function agregarFavorito($usuario_id, $curso_id) {
    $stmt = $this->db->prepare("INSERT IGNORE INTO favoritos (id_usuario, id_curso) VALUES (?, ?)");
    $stmt->bind_param("ii", $usuario_id, $curso_id);
    $stmt->execute();
}

public function eliminarFavorito($usuario_id, $curso_id) {
    $stmt = $this->db->prepare("DELETE FROM favoritos WHERE id_usuario = ? AND id_curso = ?");
    $stmt->bind_param("ii", $usuario_id, $curso_id);
    $stmt->execute();
}

public function esFavorito($usuario_id, $curso_id) {
    $stmt = $this->db->prepare("SELECT 1 FROM favoritos WHERE id_usuario = ? AND id_curso = ?");
    $stmt->bind_param("ii", $usuario_id, $curso_id);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

public function obtenerCursosConFavoritos($usuario_id) {
    $sql = "SELECT c.*, p.nombre AS profesor,
                   CASE WHEN f.id_curso IS NOT NULL THEN 1 ELSE 0 END AS es_favorito
            FROM cursos c
            JOIN profesores p ON c.id_profesor = p.id
            LEFT JOIN favoritos f ON c.id = f.id_curso AND f.id_usuario = ?
            ORDER BY es_favorito DESC, c.titulo ASC";
    $stmt = $this->db->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    return $stmt->get_result();
}

}
?>