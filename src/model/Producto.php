<?php

class Producto
{
    private $nombre;
    private $precio;
    private $descripcion;
    private $imagen;

    public function __construct($nombre, $precio, $descripcion, $imagen)
    {
        $this->nombre = $nombre ?? "";
        $this->precio = $precio ?? 0;
        $this->descripcion = $descripcion ?? "";
        $this->imagen = $imagen ?? "";
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function setImagen($imagen)
    {
        $this->imagen = $imagen;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function toString()
    {
        return "Producto " . $this->nombre . " con precio " . $this->precio . " imagen url -> " . $this->imagen . " Y descripcion: " . $this->descripcion;
    }
}
