# Proyecto de clase (Tienda)

## Requisitos técnicos

- Php
- Javascript Vanilla
- Docker (?)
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
