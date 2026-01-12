# Proyecto de clase (Tienda)

## Requisitos técnicos

- Php
- Javascript Vanilla
- Sass
- Git

## Iniciar el proyecto

- Asegurate de tener en el archivo variables.js ubicado en [su ubicacion](src/js/variables.js),
  la variable `API_URL` la cual debe tener bien definido el puerto. En mi caso,
  en mi casa lo pongo en el puerto 81, pero seguramente cuando lo ejecutes, lo tendrás
  que poner en el puerto 80 porque es el predefinido para las conexiones http.

- Luego, situate en la raiz del proyecto y haz un `npm install`.

- Finalmente, haz un `npm run sass` para compilar los archivos css.

Cuando se haya hecho todo, mueve la carpeta a tu `htdocs` de xampp. La ruta de inicio es `src/views/index.php`

Para tener los productos tienes que crear un usuario en mysql llamado `tienda` y por contraseña `tienda123`. A parte, hay que copiar el codigo del [archivo](bbdd.sql) para la creacion de la base de datos

## TODO:

- [] Crear botón para añadir un nuevo producto a la base de datos (Ale)
- [] Cambiar la lógica del eliminar producto  (Panda)
- [] Cambiar la lógica del aplicar el descuento a cada producto (Panda)
- [] Añadir un botón a cada producto para actualizar/editar dicho producto 
- [] Coger cada usuario y su contraseña desde la base de datos 
- [] Implementar las imágenes (Crear si no existe la carpeta public/img) (Ale)