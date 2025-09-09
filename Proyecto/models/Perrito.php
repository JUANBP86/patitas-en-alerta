<?php
class Perrito {
    public $id;
    public $nombre;
    public $descripcion;
    public $estado;
    public $ubicacion;
    public $fecha_registro;

    public function __construct($nombre, $descripcion, $estado, $ubicacion) {
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->estado = $estado;
        $this->ubicacion = $ubicacion;
        $this->fecha_registro = date("Y-m-d");
    }
}
?>
