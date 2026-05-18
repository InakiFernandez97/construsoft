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

## Subir a GitHub

Pasos rápidos para publicar en GitHub:

1. Crea un repositorio nuevo en GitHub (sin README ni .gitignore).
2. En tu máquina, añade el remoto y sube la rama principal:

```bash
git remote add origin https://github.com/USUARIO/NOMBRE_REPO.git
git branch -M main
git push -u origin main
```

Sustituye `USUARIO` y `NOMBRE_REPO` por los valores de tu cuenta.
