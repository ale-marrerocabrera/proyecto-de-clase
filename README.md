# Proyecto de clase (Tienda)

## Requisitos técnicos

- Php
- Javascript Vanilla
- Sass
- Git

## Iniciar el proyecto

- Asegurate de tener en el archivo variables.js ubicado en [su ubicacion](src/js/variables.js),
  la variable `API_URL` la cual debe tener bien definido el puerto.

- Luego, situate en la raiz del proyecto y haz un `npm install`.

- Finalmente, haz un `npm run sass` para compilar los archivos css.

Cuando se haya hecho todo, mueve la carpeta a tu `htdocs` de xampp. La ruta de inicio es `src/views/index.php`

Para tener los productos tienes que crear un usuario en mysql llamado `tienda` y por contraseña `tienda123`. A parte, hay que copiar el codigo del [archivo](bbdd.sql) para la creacion de la base de datos

## TODOLIST

- [x] Crear botón para añadir un nuevo producto a la base de datos y su lógica (Ale)
- [x] Cambiar la lógica del eliminar producto (Panda)
- [x] Cambiar la lógica del aplicar el descuento a cada producto (Panda)
- [x] Añadir un botón a cada producto para actualizar/editar dicho producto
- [x] Coger cada usuario y su contraseña desde la base de datos (Panda)
- [x] Implementar las imágenes (Crear si no existe la carpeta public/img) (Ale)
