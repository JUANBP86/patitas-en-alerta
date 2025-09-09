<?php
class Usuario {
    public $id;
    public $nombre;
    public $email;
    public $password;
    public $rol;
    public $ubicacion;

    public function __construct($nombre, $email, $password, $rol = "ciudadano", $ubicacion = null) {
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = password_hash($password, PASSWORD_BCRYPT);
        $this->rol = $rol;
        $this->ubicacion = $ubicacion;
    }
}
?>
