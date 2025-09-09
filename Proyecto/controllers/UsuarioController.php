<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/Usuario.php";

class UsuarioController {

    public function registrar($usuario) {
        global $conn;
        $sql = "INSERT INTO usuarios (nombre, email, password, rol, ubicacion) 
                VALUES ('{$usuario->nombre}', '{$usuario->email}', '{$usuario->password}', '{$usuario->rol}', '{$usuario->ubicacion}')";
        return $conn->query($sql);
    }

    public function login($email, $password) {
        global $conn;
        $sql = "SELECT * FROM usuarios WHERE email='$email'";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return null;
    }
}
?>
