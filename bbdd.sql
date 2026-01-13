CREATE DATABASE tienda_online
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tienda_online;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contraseña VARCHAR(255) NOT NULL,
    nombre_usuario VARCHAR(50) NOT NULL,
    rol ENUM('USER', 'ADMIN') NOT NULL DEFAULT 'USER',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    nombre_en VARCHAR(100),
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    imagen VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE carrito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_carrito_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
);

CREATE TABLE carrito_producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    carrito_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    
    CONSTRAINT fk_cp_carrito
        FOREIGN KEY (carrito_id)
        REFERENCES carrito(id)
        ON DELETE CASCADE,
        
    CONSTRAINT fk_cp_producto
        FOREIGN KEY (producto_id)
        REFERENCES productos(id)
        ON DELETE CASCADE,
        
    CONSTRAINT uk_carrito_producto
        UNIQUE (carrito_id, producto_id)
);

INSERT INTO productos (nombre, nombre_en, precio, stock, imagen) VALUES
('Camiseta básica', 'Basic T-Shirt', 12.99, 50, 'camiseta_basica.jpg'),
('Pantalón vaquero', 'Jeans', 39.99, 30, 'pantalon_vaquero.jpg'),
('Zapatillas deportivas', 'Running Shoes', 59.99, 25, 'zapatillas_deportivas.jpg'),
('Sudadera con capucha', 'Hoodie', 34.99, 20, 'sudadera_capucha.jpg'),
('Chaqueta impermeable', 'Rain Jacket', 49.99, 15, 'chaqueta_impermeable.jpg'),
('Gorra clásica', 'Classic Cap', 9.99, 40, 'gorra_clasica.jpg'),
('Mochila urbana', 'Urban Backpack', 29.99, 18, 'mochila_urbana.jpg'),
('Reloj digital', 'Digital Watch', 24.99, 22, 'reloj_digital.jpg');


  INSERT INTO usuarios (correo, `contraseña`, nombre_usuario, rol) VALUES
  (
    'admin@tienda.com',
    'admin123',
    'admin',
    'ADMIN'
  ),
  (
    'juan@tienda.com',
    'juan123',
    'juan123',
    'USER'
  ),
  (
    'maria@tienda.com',
    'maria123',
    'maria_dev',
    'USER'
  ),
  (
    'carlos@tienda.com',
    'carlos123',
    'carlos_web',
    'USER'
  );

