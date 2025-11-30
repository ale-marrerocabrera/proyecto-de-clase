export class Producto {
  nombre = "";
  precio = 0;
  img = "";

  constructor(nombre = "", precio = 0, img = "") {
    this.nombre = nombre;
    this.precio = precio;
    this.img = img;
  }
}

export class ProductoConDescuento extends Producto {
  descuentoAplicado = 0;

  constructor(producto, dto) {
    super(producto.nombre, producto.precio, producto.img);

    this.descuentoAplicado = this.calcularDto(dto);
  }

  calcularDto(porcentajeDto) {
    return this.precio * (porcentajeDto / 100);
  }

  precioFinal() {
    return this.precio - this.descuentoAplicado;
  }
}
