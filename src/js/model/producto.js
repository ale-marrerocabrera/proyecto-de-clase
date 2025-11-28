class Producto {
  nombre = "";
  precio = 0;
  img = "";

  constructor(nombre, precio, img = "") {
    this.nombre = nombre;
    this.precio = precio;
    this.img = img;
  }
}

class ProductoConDescuento extends Producto {
  calcularDto(porcentajeDto) {
    return super.precio * (porcentajeDto / 100);
  }
}
