# Construsoft Web

Código fuente del proyecto ConstruSoft

## Configuración para desarrollo local

Para trabajar en entorno local es necesario modificar el archivo `app/config/config.php` y ajustar las siguientes claves según tu entorno:

- `host` — dirección del servidor de base de datos (ej. `localhost`).
- `username` — usuario de la base de datos.
- `password` — contraseña del usuario de la base de datos.
- `dbname` — nombre de la base de datos.

El archivo incluye una sección para "CONFIGURACIÓN PARA DESARROLLO LOCAL" (comentada) y otra para "CONFIGURACIÓN PARA HOSTING"; para desarrollo local deberás descomentar o reemplazar las líneas apropiadas.

El proyecto está listo para que puedas modificar unos cuadros de texto en la interfaz (inputs/editables) según tus necesidades.

### Seguridad de la configuración

Por seguridad no subas tus credenciales reales al repositorio. Copia el archivo `app/config/config.example.php` a `app/config/config.php` y rellena tus credenciales locales antes de ejecutar la aplicación. El archivo `app/config/config.php` está ignorado por Git y no debe subirse.

Si crees que las credenciales se llegaron a exponer en el pasado, rota (cambia) las contraseñas y usuarios inmediatamente.

