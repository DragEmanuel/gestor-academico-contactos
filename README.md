# Gestor académico de contactos

Aplicación CRUD desarrollada originalmente como proyecto académico en 2023 para la
materia de Bases de Datos Avanzadas.

## Funciones

- Inicio de sesion
- Crear, consultar, modificar y eliminar contactos
- Subida validada de imagenes
- Exportacion PDF, Word y Excel
- Interfaz responsiva con Bootstrap

## Tecnologias

- PHP 8
- MariaDB/MySQL
- Bootstrap
- JavaScript y jQuery
- FPDF

## Capturas de pantalla

### Inicio de sesión

![Pantalla de inicio de sesión](docs/capturas/login.png)

### Página principal

![Agenda de contactos](docs/capturas/inicio.png)

### Modificación de contactos

![Formulario para modificar un contacto](docs/capturas/modificacion.png)

### Exportación a PDF

![Reporte de contactos en PDF](docs/capturas/exportacion_pdf.png)

## Instalación local

1. Copia el proyecto dentro de `htdocs` (por ejemplo, `htdocs/app2`).
2. Inicia Apache y MariaDB/MySQL.
3. Importa `database/schema.sql` y luego `database/seed.sql` en MariaDB/MySQL.
4. Si tu usuario de base de datos no es `root` sin contraseña, configura las
   variables de entorno indicadas abajo.
5. Abre `http://localhost/app2/login.php`.

Usuario demo:

- Usuario: `juan`
- Contraseña: `123`

La contraseña demo se almacena usando `password_hash()`. 

## Variables opcionales

La conexión lee estas variables de entorno del servidor PHP (no carga un archivo
`.env` automáticamente):

```text
DB_HOST=localhost
DB_NAME=agenda2023
DB_USER=root
DB_PASS=
```

## Seguridad y datos

Las consultas CRUD usan sentencias preparadas, las vistas principales escapan los
datos al mostrarlos y las acciones de escritura incluyen validación CSRF. Las cookies
de sesión usan `HttpOnly` y `SameSite=Lax`; `Secure` se activa al detectar HTTPS. Las
imágenes nuevas se limitan a JPG, PNG o GIF de hasta 2 MB. Los archivos dentro de
`foto/` se excluyen de Git; usa únicamente imágenes propias o con permiso para
compartir.

Esta versión es una demostración académica local; no está preparada para desplegarse
en producción sin una revisión adicional de configuración y seguridad.
