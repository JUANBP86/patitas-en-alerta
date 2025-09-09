<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/Perrito.php";

class PerritoController {

    public function registrar($perrito) {
        global $conn;
        $sql = "INSERT INTO perritos (nombre, descripcion, estado, ubicacion, fecha_registro)
                VALUES ('{$perrito->nombre}', '{$perrito->descripcion}', '{$perrito->estado}', '{$perrito->ubicacion}', NOW())";
        return $conn->query($sql);
    }

    public function listar() {
        global $conn;
        $sql = "SELECT * FROM perritos";
        return $conn->query($sql);
    }

    public function actualizarEstado($id, $estado) {
        global $conn;
        $sql = "UPDATE perritos SET estado='$estado' WHERE id=$id";
        return $conn->query($sql);
    }
}
?>

