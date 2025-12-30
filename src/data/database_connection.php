<?php
class Database {
    private $servidor = "localhost";
    private $usuario = "tienda";
    private $contraseña = "tienda123";
    private $base_datos = "tienda_online";

    private $conexion;

    public function __construct() {
        $this->conexion = new mysqli(
            $this->servidor,
            $this->usuario,
            $this->contraseña,
            $this->base_datos
        );

        if ($this->conexion->connect_error) {
            die("Conexión fallida: " . $this->conexion->connect_error);
        }
    }

    public function getConexion() {
        return $this->conexion;
    }

    public function cerrarConexion() {
        if ($this->conexion) {
            $this->conexion->close();
        }
    }
}

?>
